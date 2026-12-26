<?php

namespace Tests\Unit\Support;

use App\Support\ColorName;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class ColorNameTest extends TestCase
{
    public function test_it_reads_the_color_names_a_product_lists(): void
    {
        // 併了好幾個貨號的商品，色名前面會多一段貨號
        $this->assertSame(
            ['03' => '03 GRAY', '09' => '09 BLACK', 85 => '85 Other'],
            ColorName::fromStyleText('["03 GRAY", "482181 / 09 BLACK", "85 Other", "LIGHT PURPLE"]')
        );
    }

    public function test_a_name_that_only_repeats_the_code_is_not_a_name(): void
    {
        $this->assertSame([83 => '83 Bronze'], ColorName::fromStyleText('["82 82", "474226 / 91 91", "83 Bronze"]'));
    }

    #[DataProvider('emptyStyleTexts')]
    public function test_a_product_without_color_names_has_none(?string $styleText): void
    {
        $this->assertSame([], ColorName::fromStyleText($styleText));
    }

    public static function emptyStyleTexts(): array
    {
        return ['沒有資料' => [null], '空清單' => ['[]'], '不是 JSON' => ['GRAY']];
    }

    #[DataProvider('labels')]
    public function test_it_labels_a_color_code(string $code, array $ownNames, string $label): void
    {
        $this->assertSame($label, ColorName::label($code, $ownNames));
    }

    public static function labels(): array
    {
        return [
            '單色用共用的色名，不照抄商品上缺字的' => ['50', ['50' => '50 LIGHT GREE'], '50 LIGHT GREEN'],
            '花色用商品自己的色名' => ['85', ['85' => '85 Other'], '85 Other'],
            '這件不賣了，用各商品共用的色名' => ['09', ['03' => '03 GRAY'], '09 BLACK'],
            '開頭不是 0 的色號' => ['69', [], '69 NAVY'],
            '花色在商品上沒有名字，保留色號' => ['85', [], '色號 85'],
            '沒看過的色號' => ['20', [], '色號 20'],
        ];
    }
}
