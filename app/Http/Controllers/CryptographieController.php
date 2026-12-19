<?php

namespace App\Http\Controllers;

use App\Services\DjangoApiService;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use RuntimeException;

class CryptographieController extends Controller
{
    public function index()
    {
        return view('cryptographie.index');
    }

    public function execute(Request $request, DjangoApiService $django)
    {
        $validated = $request->validate([
            'action' => ['required', 'in:encrypt,decrypt'],
            'text' => ['required', 'string', 'max:10000'],
        ]);

        try {
            $response = $django->postInternal('crypto/', [
                'algorithm' => 'aes256',
                'action' => $validated['action'],
                'text' => $validated['text'],
            ]);
        } catch (ConnectionException $exception) {
            return back()
                ->withInput()
                ->withErrors([
                    'api' => 'Impossible de joindre le service cryptographique Django.',
                ]);
        } catch (RuntimeException $exception) {
            return back()
                ->withInput()
                ->withErrors([
                    'api' => $exception->getMessage(),
                ]);
        }

        if (!$response->successful()) {
            $message = $response->json('error');

            return back()
                ->withInput()
                ->withErrors([
                    'api' => is_string($message)
                        ? $message
                        : 'Le service cryptographique a refusé la demande.',
                ]);
        }

        return redirect()
            ->route('cryptographie.index')
            ->with('crypto_result', $response->json('result'))
            ->with('crypto_action', $validated['action']);
    }
}
