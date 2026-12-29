<?php

namespace App\Support;

/**
 * 官網的色名，連同色號一起顯示（例如「03 GRAY」）。
 *
 * 單色的色號在各商品叫同一個名字，先查共用的對照：商品只列現在在賣的顏色，穿搭裡常有已經不賣的，
 * 商品上的色名偶爾也會缺字。80 以後是花色，各商品不同，用商品自己的色名，叫不出名字時只寫色號。
 */
final class ColorName
{
    private const STANDARD = [
        '00' => 'WHITE', '01' => 'OFF WHITE', '02' => 'LIGHT GRAY', '03' => 'GRAY', '04' => 'GRAY',
        '05' => 'GRAY', '06' => 'GRAY', '07' => 'GRAY', '08' => 'DARK GRAY', '09' => 'BLACK',
        '10' => 'PINK', '11' => 'PINK', '12' => 'PINK', '13' => 'RED', '14' => 'RED',
        '15' => 'RED', '16' => 'RED', '17' => 'RED', '18' => 'WINE', '19' => 'WINE',
        '21' => 'LIGHT ORANGE', '22' => 'ORANGE', '23' => 'ORANGE', '24' => 'ORANGE', '25' => 'ORANGE',
        '26' => 'ORANGE', '27' => 'ORANGE', '28' => 'DARK ORANGE', '29' => 'DARK ORANGE',
        '30' => 'NATURAL', '31' => 'BEIGE', '32' => 'BEIGE', '33' => 'KHAKI', '34' => 'BROWN',
        '35' => 'BROWN', '36' => 'BROWN', '37' => 'BROWN', '38' => 'DARK BROWN', '39' => 'DARK BROWN',
        '40' => 'CREAM', '41' => 'YELLOW', '42' => 'YELLOW', '43' => 'YELLOW', '44' => 'YELLOW',
        '45' => 'YELLOW', '46' => 'YELLOW', '47' => 'YELLOW', '48' => 'YELLOW', '49' => 'MUSTARD',
        '50' => 'LIGHT GREEN', '51' => 'GREEN', '52' => 'GREEN', '53' => 'GREEN', '54' => 'GREEN',
        '55' => 'GREEN', '56' => 'OLIVE', '57' => 'OLIVE', '58' => 'DARK GREEN', '59' => 'DARK GREEN',
        '60' => 'LIGHT BLUE', '61' => 'BLUE', '62' => 'BLUE', '63' => 'BLUE', '64' => 'BLUE',
        '65' => 'BLUE', '66' => 'BLUE', '67' => 'BLUE', '68' => 'BLUE', '69' => 'NAVY',
        '70' => 'LIGHT PURPLE', '71' => 'PURPLE', '72' => 'PURPLE', '73' => 'PURPLE', '74' => 'PURPLE',
        '75' => 'PURPLE', '76' => 'PURPLE', '77' => 'PURPLE', '78' => 'PURPLE', '79' => 'DARK PURPLE',
    ];

    /**
     * 商品自己列的色名，以色號為鍵。併了好幾個貨號的商品，官網會在前面多寫貨號（「482181 / 09 BLACK」），不顯示；
     * 只是重複色號的（「82 82」）不算色名。
     *
     * @return array<string, string>
     */
    public static function fromStyleText(?string $styleText): array
    {
        $names = [];

        foreach (json_decode((string) $styleText, true) ?: [] as $text) {
            if (preg_match('/^(?:\d+ \/ )?((\d{2}) (?!\2$).+)$/', (string) $text, $matches)) {
                $names[$matches[2]] = $matches[1];
            }
        }

        return $names;
    }

    /**
     * @param  array<string, string>  $ownNames  fromStyleText() 的結果
     */
    public static function label(string $code, array $ownNames): string
    {
        if (isset(self::STANDARD[$code])) {
            return "{$code} ".self::STANDARD[$code];
        }

        return $ownNames[$code] ?? "色號 {$code}";
    }
}
