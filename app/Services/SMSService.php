<?php

namespace App\Services;

use Twilio\Rest\Client;
use Illuminate\Support\Facades\Log;

class SMSService
{
    protected $client;
    protected $whatsappFrom;

    public function __construct()
    {
        $accountSid = config('services.twilio.account_sid');
        $authToken = config('services.twilio.auth_token');
        $this->whatsappFrom = config('services.twilio.whatsapp_from');

        if ($accountSid && $authToken) {
            $this->client = new Client($accountSid, $authToken);
        }
    }

    public function sendVerificationCode($phoneNumber, $code)
    {
        try {
            $accountSid = config('services.twilio.account_sid');
            $authToken = config('services.twilio.auth_token');
            
            if (!$accountSid || !$authToken) {
                $missing = [];
                if (!$accountSid) $missing[] = 'TWILIO_ACCOUNT_SID';
                if (!$authToken) $missing[] = 'TWILIO_AUTH_TOKEN';
                
                Log::error('Twilio credentials missing in .env file. Missing: ' . implode(', ', $missing));
                Log::error('Please add these to your .env file:');
                Log::error('TWILIO_ACCOUNT_SID=your_account_sid_here');
                Log::error('TWILIO_AUTH_TOKEN=your_auth_token_here');
                Log::error('TWILIO_WHATSAPP_FROM=whatsapp:+14155238886');
                return false;
            }

            if (!$this->client) {
                Log::error('Failed to initialize Twilio client');
                return false;
            }

            if (!$this->whatsappFrom) {
                Log::error('TWILIO_WHATSAPP_FROM not configured in .env');
                return false;
            }

            // Format phone number for WhatsApp (must include country code)
            $whatsappNumber = $this->formatWhatsAppNumber($phoneNumber);

            $message = "Your Volta Game Center verification code is: {$code}";

            Log::info("Attempting to send WhatsApp OTP to whatsapp:{$whatsappNumber} from whatsapp:{$this->whatsappFrom}");

            $messageResult = $this->client->messages->create(
                "whatsapp:{$whatsappNumber}",
                [
                    'from' => "whatsapp:{$this->whatsappFrom}",
                    'body' => $message
                ]
            );

            Log::info("WhatsApp OTP sent successfully to {$whatsappNumber}. Message SID: {$messageResult->sid}");
            return true;
        } catch (\Twilio\Exceptions\RestException $e) {
            $errorMsg = $e->getMessage();
            $errorCode = $e->getCode();
            Log::error("Twilio REST API Error [{$errorCode}]: {$errorMsg}");
            
            // Provide user-friendly error messages
            if (str_contains($errorMsg, 'not a valid WhatsApp number')) {
                Log::error("The phone number {$phoneNumber} is not registered with Twilio WhatsApp Sandbox");
            } elseif (str_contains($errorMsg, 'not authorized')) {
                Log::error("Twilio account not authorized. Check your Account SID and Auth Token");
            }
            
            return false;
        } catch (\Exception $e) {
            Log::error("Failed to send WhatsApp OTP: " . $e->getMessage());
            Log::error("Error class: " . get_class($e));
            Log::error("Stack trace: " . $e->getTraceAsString());
            return false;
        }
    }

    protected function formatWhatsAppNumber($phoneNumber)
    {
        // Remove any spaces and ensure it starts with country code
        $phoneNumber = preg_replace('/\s+/', '', $phoneNumber);
        
        // If it doesn't start with +, add it
        if (!str_starts_with($phoneNumber, '+')) {
            $phoneNumber = '+' . $phoneNumber;
        }
        
        return $phoneNumber;
    }
}

