<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class TranslateController extends Controller
{
    public function translate(Request $request): JsonResponse
    {
        $request->validate([
            'text' => 'required|string|max:5000',
            'from' => 'required|string|in:vi,en',
            'to' => 'required|string|in:vi,en',
        ]);

        $text = $request->input('text');
        $from = $request->input('from');
        $to = $request->input('to');

        if ($from === $to) {
            return response()->json(['translated' => $text]);
        }

        try {
            $response = Http::withoutVerifying()
                ->get('https://translate.googleapis.com/translate_a/single', [
                    'client' => 'gtx',
                    'sl' => $from,
                    'tl' => $to,
                    'dt' => 't',
                    'q' => $text,
                ]);

            if ($response->successful()) {
                $result = $response->json();
                $translated = '';
                if (is_array($result) && is_array($result[0])) {
                    foreach ($result[0] as $segment) {
                        if (is_array($segment) && isset($segment[0])) {
                            $translated .= $segment[0];
                        }
                    }
                }

                if ($translated) {
                    return response()->json(['translated' => $translated]);
                }
            }

            return response()->json(['error' => 'Không thể dịch. Vui lòng thử lại.'], 422);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Lỗi kết nối dịch vụ dịch.'], 500);
        }
    }

    public function translateBatch(Request $request): JsonResponse
    {
        $request->validate([
            'fields' => 'required|array',
            'fields.*.text' => 'required|string|max:5000',
            'fields.*.key' => 'required|string',
            'from' => 'required|string|in:vi,en',
            'to' => 'required|string|in:vi,en',
        ]);

        $fields = $request->input('fields');
        $from = $request->input('from');
        $to = $request->input('to');

        if ($from === $to) {
            $results = [];
            foreach ($fields as $field) {
                $results[$field['key']] = $field['text'];
            }
            return response()->json(['translations' => $results]);
        }

        $results = [];

        try {
            foreach ($fields as $field) {
                $text = $field['text'];
                if (empty(trim($text))) {
                    $results[$field['key']] = '';
                    continue;
                }

                $response = Http::withoutVerifying()
                    ->get('https://translate.googleapis.com/translate_a/single', [
                        'client' => 'gtx',
                        'sl' => $from,
                        'tl' => $to,
                        'dt' => 't',
                        'q' => $text,
                    ]);

                if ($response->successful()) {
                    $data = $response->json();
                    $translated = '';
                    if (is_array($data) && is_array($data[0])) {
                        foreach ($data[0] as $segment) {
                            if (is_array($segment) && isset($segment[0])) {
                                $translated .= $segment[0];
                            }
                        }
                    }
                    $results[$field['key']] = $translated ?: $text;
                } else {
                    $results[$field['key']] = $text;
                }
            }

            return response()->json(['translations' => $results]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Lỗi kết nối dịch vụ dịch.'], 500);
        }
    }
}
