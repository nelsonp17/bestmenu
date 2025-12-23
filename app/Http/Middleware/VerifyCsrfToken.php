<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Cookie\CookieValuePrefix;
use Illuminate\Http\Response;
use Illuminate\Session\TokenMismatchException;

class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array<int, string>
     */
    protected $except = [
        '/payment/sslcommerz/*',
        '/payment/paytm/*',
        '/payment/cashfree/*',
        '/payment/phonepe/*',
        '/api/*',
        '/graphql',
        '/publish-event'
    ];

    /**
     * Get the CSRF token from the request.
     *
     * This overridden method will only look for the token in the X-XSRF-TOKEN header.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string|null
     */
//    protected function getTokenFromRequest($request): ?string
//    {
//        $token = null;
//        if ($header = $request->header('X-XSRF-TOKEN')) {
//            try {
//                // Laravel's default behavior is to encrypt the XSRF-TOKEN cookie.
//                // JavaScript frameworks typically send this encrypted value in the X-XSRF-TOKEN header.
//                // The 'static::serialized()' part is important for proper decryption.
//                $token = CookieValuePrefix::remove($this->encrypter->decrypt($header, static::serialized()));
//            } catch (DecryptException $e) {
//                // If decryption fails (e.g., malformed token), treat it as an invalid or missing token.
//                $token = '';
//            }
//        }
//
//        return $token;
//    }

//    public function handle($request, Closure $next)
//    {
//        if (
//            $this->isReading($request) ||
//            $this->runningUnitTests() ||
//            $this->inExceptArray($request) ||
//            $this->tokensMatch($request)
//        ) {
//            return tap($next($request), function ($response) use ($request) {
//                if ($this->shouldAddXsrfTokenCookie()) {
//                    $this->addCookieToResponse($request, $response);
//                }
//            });
//        }
//
//        throw new TokenMismatchException('CSRF token mismatch.');
//        return $next($request);
//    }
}
