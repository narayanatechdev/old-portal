<?php


namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ArithmeticCaptcha
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next)
    {
        $num1 = rand(1, 9);
        $num2 = rand(1, 9);
        $operator = rand(0, 1) ? '+' : '-';
        $captcha = $operator === '+' ? $num1 + $num2 : $num1 - $num2;

        session(['captcha_num1' => $num1, 'captcha_num2' => $num2, 'captcha_operator' => $operator, 'captcha' => $captcha]);

        return $next($request);
    }
}

