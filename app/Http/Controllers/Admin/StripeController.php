<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\StripePaymentService;
use App\Models\Restaurant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class StripeController extends Controller
{
    protected $stripeService;

    public function __construct(StripePaymentService $stripeService)
    {
        $this->stripeService = $stripeService;
    }

    /**
     * Dashboard de pagos de Stripe para Admin
     */
    public function dashboard()
    {
        try {
            $restaurants = Restaurant::with('paymentSettings')->where('is_active', true)->get();
            
            $connectedAccounts = $restaurants->filter(function($restaurant) {
                return $restaurant->paymentSettings && 
                       $restaurant->paymentSettings->stripe_account_id;
            });

            $totalBalance = 0;
            $pendingBalance = 0;
            
            foreach ($connectedAccounts as $restaurant) {
                if ($restaurant->paymentSettings->stripe_account_id) {
                    $balance = $this->stripeService->getAccountBalance($restaurant->paymentSettings->stripe_account_id);
                    if ($balance) {
                        $totalBalance += $balance['available'][0]['amount'] ?? 0;
                        $pendingBalance += $balance['pending'][0]['amount'] ?? 0;
                    }
                }
            }

            return view('admin.stripe.dashboard', compact(
                'restaurants', 
                'connectedAccounts', 
                'totalBalance', 
                'pendingBalance'
            ));

        } catch (\Exception $e) {
            Log::error('Error en dashboard Stripe Admin: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Error al cargar el dashboard de pagos.']);
        }
    }

    /**
     * Listar todas las cuentas de Stripe
     */
    public function accounts()
    {
        try {
            $restaurants = Restaurant::with('paymentSettings')->get();
            
            $accountsData = [];
            foreach ($restaurants as $restaurant) {
                if ($restaurant->paymentSettings && $restaurant->paymentSettings->stripe_account_id) {
                    $accountInfo = $this->stripeService->getAccountInfo($restaurant->paymentSettings->stripe_account_id);
                    $accountsData[] = [
                        'restaurant' => $restaurant,
                        'account_info' => $accountInfo
                    ];
                }
            }

            return view('admin.stripe.accounts', compact('accountsData'));

        } catch (\Exception $e) {
            Log::error('Error al listar cuentas Stripe: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Error al cargar las cuentas.']);
        }
    }

    /**
     * Crear cuenta de Stripe para un restaurante
     */
    public function createAccountForRestaurant(Restaurant $restaurant)
    {
        try {
            if (!$restaurant->paymentSettings) {
                $restaurant->paymentSettings()->create(['provider' => 'stripe']);
            }

            $accountId = $this->stripeService->createConnectedAccount($restaurant);
            
            if ($accountId) {
                $restaurant->paymentSettings->update([
                    'stripe_account_id' => $accountId
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Cuenta de Stripe creada exitosamente.',
                    'account_id' => $accountId
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Error al crear la cuenta de Stripe.'
            ]);

        } catch (\Exception $e) {
            Log::error('Error al crear cuenta Stripe: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error interno del servidor.'
            ]);
        }
    }

    /**
     * Crear link de onboarding
     */
    public function createOnboardingLink(Restaurant $restaurant)
    {
        try {
            if (!$restaurant->paymentSettings || !$restaurant->paymentSettings->stripe_account_id) {
                return response()->json([
                    'success' => false,
                    'message' => 'El restaurante no tiene cuenta de Stripe.'
                ]);
            }

            $onboardingUrl = $this->stripeService->createOnboardingLink(
                $restaurant->paymentSettings->stripe_account_id,
                route('admin.stripe.return', $restaurant->id)
            );

            return response()->json([
                'success' => true,
                'onboarding_url' => $onboardingUrl
            ]);

        } catch (\Exception $e) {
            Log::error('Error al crear onboarding link: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al crear el enlace de configuración.'
            ]);
        }
    }

    /**
     * Obtener estado de la cuenta
     */
    public function getAccountStatus(Restaurant $restaurant)
    {
        try {
            if (!$restaurant->paymentSettings || !$restaurant->paymentSettings->stripe_account_id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Sin cuenta de Stripe'
                ]);
            }

            $accountInfo = $this->stripeService->getAccountInfo($restaurant->paymentSettings->stripe_account_id);
            
            return response()->json([
                'success' => true,
                'account_info' => $accountInfo
            ]);

        } catch (\Exception $e) {
            Log::error('Error al obtener estado de cuenta: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener información de la cuenta.'
            ]);
        }
    }

    /**
     * Desconectar cuenta de Stripe
     */
    public function disconnect(Restaurant $restaurant)
    {
        try {
            if ($restaurant->paymentSettings) {
                $restaurant->paymentSettings->update([
                    'stripe_account_id' => null
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Cuenta desconectada exitosamente.'
            ]);

        } catch (\Exception $e) {
            Log::error('Error al desconectar cuenta: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al desconectar la cuenta.'
            ]);
        }
    }

    /**
     * Manejar retorno del onboarding
     */
    public function handleOnboardingReturn(Restaurant $restaurant)
    {
        return redirect()->route('admin.stripe.accounts')->with('success', 'Configuración de Stripe completada para ' . $restaurant->name);
    }

    /**
     * Crear pago manual
     */
    public function createPayout(Request $request)
    {
        $request->validate([
            'restaurant_id' => 'required|exists:restaurants,id',
            'amount' => 'required|numeric|min:1'
        ]);

        try {
            $restaurant = Restaurant::with('paymentSettings')->findOrFail($request->restaurant_id);
            
            if (!$restaurant->paymentSettings || !$restaurant->paymentSettings->stripe_account_id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Restaurante sin cuenta de Stripe configurada.'
                ]);
            }

            $result = $this->stripeService->createPayout(
                $restaurant->paymentSettings->stripe_account_id,
                $request->amount * 100 // Convertir a centavos
            );

            return response()->json([
                'success' => true,
                'message' => 'Pago creado exitosamente.',
                'payout_id' => $result['id'] ?? null
            ]);

        } catch (\Exception $e) {
            Log::error('Error al crear payout: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al procesar el pago.'
            ]);
        }
    }

    /**
     * Obtener transacciones
     */
    public function getTransactions(Request $request)
    {
        try {
            $restaurant = Restaurant::with('paymentSettings')->findOrFail($request->restaurant_id);
            
            if (!$restaurant->paymentSettings || !$restaurant->paymentSettings->stripe_account_id) {
                return response()->json(['transactions' => []]);
            }

            $transactions = $this->stripeService->getTransactions($restaurant->paymentSettings->stripe_account_id);

            return response()->json([
                'success' => true,
                'transactions' => $transactions
            ]);

        } catch (\Exception $e) {
            Log::error('Error al obtener transacciones: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'transactions' => []
            ]);
        }
    }

    /**
     * Reporte de comisiones
     */
    public function getFeeReport(Request $request)
    {
        try {
            $startDate = $request->start_date ?? now()->subMonth()->format('Y-m-d');
            $endDate = $request->end_date ?? now()->format('Y-m-d');

            $restaurants = Restaurant::with('paymentSettings')->get();
            $feeReport = [];

            foreach ($restaurants as $restaurant) {
                if ($restaurant->paymentSettings && $restaurant->paymentSettings->stripe_account_id) {
                    $fees = $this->stripeService->getFeeReport(
                        $restaurant->paymentSettings->stripe_account_id,
                        $startDate,
                        $endDate
                    );
                    
                    $feeReport[] = [
                        'restaurant' => $restaurant,
                        'fees' => $fees
                    ];
                }
            }

            return response()->json([
                'success' => true,
                'fee_report' => $feeReport
            ]);

        } catch (\Exception $e) {
            Log::error('Error al generar reporte de comisiones: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al generar el reporte.'
            ]);
        }
    }
} 