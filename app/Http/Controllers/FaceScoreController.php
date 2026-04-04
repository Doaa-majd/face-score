<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class FaceScoreController extends Controller
{
    private const TEMP_DIR = 'facescore-temp';

    public function index()
    {
        return view('facescore.index');
    }

    public function analyze(Request $request): JsonResponse
    {
        $request->validate([
            'image' => ['required', 'file', 'mimes:jpeg,jpg,png,gif,webp', 'max:10240'],
        ]);

        $file = $request->file('image');
        $ext = strtolower($file->getClientOriginalExtension() ?: $file->extension());
        $token = Str::random(32);
        $storedName = $token.'.'.$ext;

        Storage::disk('local')->putFileAs(self::TEMP_DIR, $file, $storedName);

        $fullPath = storage_path('app/'.self::TEMP_DIR.'/'.$storedName);
        $hash = is_readable($fullPath) ? md5_file($fullPath) : md5($token);

        return response()->json([
            'preview_url' => route('facescore.preview', ['file' => $storedName]),
            'platforms' => $this->platformScores($hash),
        ]);
    }

    public function preview(string $file): BinaryFileResponse
    {
        if (! preg_match('/^[A-Za-z0-9]{32}\.[a-z0-9]+$/', $file)) {
            abort(404);
        }

        $path = storage_path('app/'.self::TEMP_DIR.'/'.basename($file));
        if (! is_file($path)) {
            abort(404);
        }

        return response()->file($path);
    }

    /**
     * @return array<int, array{name: string, score: float, insight: string, tips: array<int, string>}>
     */
    private function platformScores(string $hash): array
    {
        $seed = hexdec(substr($hash, 0, 8));

        return [
            $this->linkedinBlock($seed),
            $this->xBlock($seed + 11),
            $this->facebookBlock($seed + 23),
        ];
    }

    /**
     * @return array{name: string, score: float, insight: string, tips: array<int, string>}
     */
    private function linkedinBlock(int $seed): array
    {
        $score = $this->pseudoScore($seed, 7.2, 9.4);
        $insights = [
            'Professional and trustworthy appearance.',
            'Strong headshot framing suits a LinkedIn profile.',
            'Approachable expression; reads well at thumbnail size.',
            'Clear focal point; good for recruiter-first impressions.',
        ];
        $tipPools = [
            ['Improve lighting on your face', 'Use a neutral or blurred background', 'Dress one notch above your target role', 'Keep the frame shoulders-up'],
            ['Soften harsh shadows with a second light source', 'Avoid heavy beauty filters', 'Ensure eyes are sharp and in focus', 'Square crop often performs well'],
            ['Align with industry norms (creative vs. corporate)', 'High-resolution export for crisp display', 'Warm white balance reads friendly', 'Minimal jewelry keeps attention on you'],
        ];

        return [
            'name' => 'LinkedIn',
            'score' => $score,
            'insight' => $insights[$seed % count($insights)],
            'tips' => $tipPools[$seed % count($tipPools)],
        ];
    }

    /**
     * @return array{name: string, score: float, insight: string, tips: array<int, string>}
     */
    private function xBlock(int $seed): array
    {
        $score = $this->pseudoScore($seed, 6.5, 9.1);
        $insights = [
            'Bold, readable at small sizes in the timeline.',
            'High contrast helps on dark mode feeds.',
            'Personality-forward; fits conversational platforms.',
            'Strong visual hook for profile visits.',
        ];
        $tipPools = [
            ['Crop tighter for mobile thumbnails', 'Avoid busy patterns behind the head', 'Slight smile increases perceived authenticity', 'Test how it looks in a circle crop'],
            ['Reduce glare on glasses if present', 'One clear subject; avoid group shots', 'Slightly higher exposure helps on OLED', 'Skip watermarks for profile photos'],
            ['Color pop can help but keep it tasteful', 'Avoid extreme angles for recognition', 'Sharp export; X compresses aggressively', 'Consider how it pairs with your banner'],
        ];

        return [
            'name' => 'X (Twitter)',
            'score' => $score,
            'insight' => $insights[$seed % count($insights)],
            'tips' => $tipPools[$seed % count($tipPools)],
        ];
    }

    /**
     * @return array{name: string, score: float, insight: string, tips: array<int, string>}
     */
    private function facebookBlock(int $seed): array
    {
        $score = $this->pseudoScore($seed, 6.8, 9.3);
        $insights = [
            'Friendly and relatable for friends-and-family context.',
            'Natural lighting reads authentic in social feeds.',
            'Balanced composition works across cover and posts.',
            'Warm tone suits community-oriented sharing.',
        ];
        $tipPools = [
            ['Use soft, even lighting', 'Avoid cluttered backgrounds', 'Eye contact with camera builds trust', 'Keep filters subtle'],
            ['Horizontal-safe crop if used in shared posts', 'Brighten slightly; mobile screens vary', 'Avoid text overlays on the face', 'Consistent look with other social profiles'],
            ['Smile that matches your usual expression', 'Watch for redeye in flash photos', 'HDR off if skin looks unnatural', 'Export sRGB for consistent colors'],
        ];

        return [
            'name' => 'Facebook',
            'score' => $score,
            'insight' => $insights[$seed % count($insights)],
            'tips' => $tipPools[$seed % count($tipPools)],
        ];
    }

    private function pseudoScore(int $seed, float $min, float $max): float
    {
        $t = ($seed % 1000) / 999;

        return round($min + ($max - $min) * $t, 1);
    }
}
