<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RemoveAdditionalMobile
{
    /**
     * Handle an incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse) $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $firstStringCharacter = substr($request['phone'], 0, 1);
        if ($firstStringCharacter == "+") {
            $request['phone'] = substr($request['phone'], 1);
        }
        $request['phone'] = str_replace(' ', '', $request['phone']);

        if ($this->containsArabicNumerals($request['phone'])) {
            $englishPhoneNumber = $this->arabicToEnglishNumerals($request['phone']);
            $request['phone'] = $englishPhoneNumber;
        }

        return $next($request);
    }

    function containsArabicNumerals($input)
    {
        // Regular expression to check for Arabic numerals in the input string
        $arabicNumeralsPattern = '/[٠-٩]/u';

        return preg_match($arabicNumeralsPattern, $input) === 1;
    }

    function arabicToEnglishNumerals($input)
    {
        $arabicNumerals = ['٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩'];
        $englishNumerals = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];

        return str_replace($arabicNumerals, $englishNumerals, $input);
    }
}
