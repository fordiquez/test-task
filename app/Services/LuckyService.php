<?php
namespace App\Services;

class LuckyService
{
    public function play(): array
    {
        $number = random_int(1,1000);

        $win = $number % 2 === 0;

        $amount = 0;

        if ($win) {

            if ($number > 900) {
                $amount = $number * 0.7;

            } elseif ($number > 600) {
                $amount = $number * 0.5;

            } elseif ($number > 300) {
                $amount = $number * 0.3;

            } else {
                $amount = $number * 0.1;
            }
        }

        return [
            'random_number' => $number,
            'result' => $win ? 'win' : 'lose',
            'amount' => round( $amount, 2),
        ];
    }
}
