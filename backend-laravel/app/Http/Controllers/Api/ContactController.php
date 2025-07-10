<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    public function store(Request $request){

        // validazione dati
        $validator = Validator::make($request->all(), [
            'nome' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'messaggio' => 'required|string|min:10|max:1000'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Dati non validi',
                'errors' => $validator->errors()
            ], 422);
        }

        // salvataggio dati validati
        $data = $validator->validated();

        try {
            //composizione ed invio email
            $this->sendEmail($data);

            return response()->json([
                'success' => true,
                'message' => 'Messaggio inviato con successo!'
            ], 200);

        } catch (\Exception $e) {
            Log::error('Errore invio messaggio: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Errore interno al server'
            ], 500);
        }
    }

    private function sendEmail($datiForm) {
        $emailBody = $this->composeEmailbody($datiForm);

        Mail::raw($emailBody, function($message) use ($datiForm) {
            $message->to(env('MAIL_FROM_ADDRESS'))
                   ->subject('Nuovo contatto dal portafoglio')
                   ->replyTo($datiForm['email'], $datiForm['nome']);
        });
    }

    private function composeEmailbody($datiForm) {
        return "
=== NUOVO MESSAGGIO DAL PORTAFOGLIO ===

👤 MITTENTE:
Nome: {$datiForm['nome']}
Email: {$datiForm['email']}

📝 MESSAGGIO:
{$datiForm['messaggio']}

⏰ DATA: " . now()->format('d/m/Y H:i:s') . "

=====================================
        ";
    }
}
