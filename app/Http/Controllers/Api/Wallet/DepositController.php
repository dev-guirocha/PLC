<?php

namespace App\Http\Controllers\Api\Wallet;

use App\Http\Controllers\Controller;
use App\Models\Deposit;
use App\Models\Gateway;
use App\Models\Transaction;
use App\Traits\Gateways\DigitoPayTrait;
use App\Traits\Gateways\EzzepayTrait;
use App\Traits\Gateways\BsPayTrait;
use App\Traits\Gateways\SuitpayTrait;
use Illuminate\Http\Request;

class DepositController extends Controller
{
    use SuitpayTrait, DigitoPayTrait, EzzepayTrait, BsPayTrait;

    /**
     * @param Request $request
     * @return array|false[]
     */
    public function submitPayment(Request $request)
    {
        switch ($request->gateway) {
            case 'suitpay':
                return self::requestQrcode($request);
            case 'ezzepay':
                return self::requestQrcodeEzze($request);
            case 'digitopay':
                return self::requestQrcodeDigito($request);
            case 'bspay': 
                return self::requestQrcodeBsPay($request); 
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function consultStatusTransactionPix(Request $request)
    {
        return self::consultStatusTransaction($request);
    }
        /**
     * @param $request
     * @return \Illuminate\Http\JsonResponse
     */
    public static function consultStatusTransaction($request)
    {
        self::generateCredentials();
    
        $transaction = Transaction::where('payment_id', $request->input("idTransaction"))->first();
        
        if ($transaction != null && $transaction->status) {
            return response()->json(['status' => 'PAID']);
        } elseif ($transaction != null) {
            // Transação encontrada, mas ainda não paga
            return response()->json(['status' => 'PENDING']);
        } else {
            // Transação não encontrada
            return response()->json(['status' => 'NOT_FOUND'], 404);
        }
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $deposits = Deposit::whereUserId(auth('api')->id())->paginate();
        return response()->json(['deposits' => $deposits], 200);
    }

    /**
     * Retorna os gateways disponíveis para depósito
     * Verifica se estão habilitados e se têm credenciais configuradas
     */
    public function availableGateways()
    {
        $setting = \Helper::getSetting();
        $gateway = Gateway::first();
        
        $availableGateways = [];
        
        // SuitPay
        if ($setting->suitpay_is_enable && !empty($gateway)) {
            $hasCredentials = !empty($gateway->suitpay_uri) && 
                             !empty($gateway->suitpay_cliente_id) && 
                             !empty($gateway->suitpay_cliente_secret);
            
            if ($hasCredentials) {
                $availableGateways[] = [
                    'key' => 'suitpay',
                    'name' => 'SuitPay',
                    'min_deposit' => $setting->min_deposit,
                    'max_deposit' => $setting->max_deposit,
                ];
            }
        }
        
        // Ezzepay
        if ($setting->ezzepay_is_enable && !empty($gateway)) {
            $hasCredentials = !empty($gateway->ezze_uri) && 
                             !empty($gateway->ezze_client) && 
                             !empty($gateway->ezze_secret);
            
            if ($hasCredentials) {
                $availableGateways[] = [
                    'key' => 'ezzepay',
                    'name' => 'EzzePay',
                    'min_deposit' => $setting->min_deposit,
                    'max_deposit' => $setting->max_deposit,
                ];
            }
        }
        
        // DigitoPay
        if ($setting->digito_is_enable && !empty($gateway)) {
            $hasCredentials = !empty($gateway->digito_uri) && 
                             !empty($gateway->digito_client) && 
                             !empty($gateway->digito_secret);
            
            if ($hasCredentials) {
                $availableGateways[] = [
                    'key' => 'digitopay',
                    'name' => 'Digito Pay',
                    'min_deposit' => $setting->min_deposit,
                    'max_deposit' => $setting->max_deposit,
                ];
            }
        }
        
        // BSPay
        if ($setting->bspay_is_enable && !empty($gateway)) {
            $hasCredentials = !empty($gateway->bspay_uri) && 
                             !empty($gateway->bspay_cliente_id) && 
                             !empty($gateway->bspay_cliente_secret);
            
            if ($hasCredentials) {
                $availableGateways[] = [
                    'key' => 'bspay',
                    'name' => 'BSPay',
                    'min_deposit' => $setting->min_deposit,
                    'max_deposit' => $setting->max_deposit,
                ];
            }
        }
        
        return response()->json([
            'gateways' => $availableGateways,
            'min_deposit' => $setting->min_deposit,
            'max_deposit' => $setting->max_deposit,
        ], 200);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
