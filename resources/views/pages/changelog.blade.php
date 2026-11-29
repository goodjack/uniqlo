@extends('layouts.master')

@section('title', '更新日誌')

@section('content')
    <div class="ts attached very padded horizontally fitted secondary segment">
        <div class="ts container">
            <div class="ts hidden divider"></div>
            <div class="ts basic segment">
                <h1 class="ts header">
                    UQ 搜尋更新日誌
                    <div class="sub header">
                        紀錄本站的成長史
                    </div>
                </h1>
            </div>
            <div class="ts hidden divider"></div>
        </div>
    </div>
    <div class="ts attached very padded horizontally fitted segment">
        <div class="ts container relaxed stackable grid">
            <!-- 左側區塊 -->
            <div class="eight wide column">
                <!-- 文章 -->
                <div class="ts basic segment">
                    <!-- 標題 -->
                    <h2 class="ts dividing header">
                        v4.4.0
                    </h2>
                    <!-- / 標題 -->
                    <div class="ts large compact basic fitted secondary message">
                        <div class="header">全新功能上線</div>
                        <ul>
                            <li>商品頁全新改版，照逛商品的順序重新排列</li>
                            <li>新增「穿搭統計」：最多人穿的顏色、尺寸、男女比例、身高分布與常見搭配，還有不同身高穿的尺寸表</li>
                            <li>新增「社群人氣話題」標籤與清單頁，清單頁與分類頁也能用它篩選</li>
                            <li>商品實照補上官網全部照片與影片，也收進日本版的照片與影片</li>
                            <li>新增「商品特點」段落，用圖片和說明介紹商品重點</li>
                        </ul>
                        <div class="header">功能優化</div>
                        <ul>
                            <li>同一則穿搭只顯示一次，不再重複；「穿搭 TOP」標籤與經常搭配商品也不再重複計算</li>
                            <li>社群熱推不再出現重複的貼文，無法嵌入的貼文改用連結預覽</li>
                            <li>商品頁與穿搭頁的照片和影片都能點開放大、左右切換</li>
                            <li>商品規格補上產地、材質與洗滌方式，圖片與資訊會定期更新</li>
                            <li>商品卡片的標籤更簡潔</li>
                        </ul>
                    </div>
                </div>
                <!-- / 文章 -->
                <!-- 文章 -->
                <div class="ts basic segment">
                    <!-- 標題 -->
                    <h2 class="ts dividing header">
                        v4.3.0
                    </h2>
                    <!-- / 標題 -->
                    <div class="ts large compact basic fitted secondary message">
                        <div class="header">全新功能上線</div>
                        <ul>
                            <li>掃描吊牌條碼，直接找到商品</li>
                            <li>商品頁新增「社群熱推」，看大家怎麼穿</li>
                            <li>清單頁可以依「降價最多」排序</li>
                            <li>分享時可以選 Threads</li>
                        </ul>
                        <div class="header">功能優化</div>
                        <ul>
                            <li>頁面載入更快</li>
                            <li>手機版多項改善，商品圖片可以橫向滑動，篩選面板重新設計</li>
                            <li>修正價格走勢圖的日期順序</li>
                            <li>補齊部分商品缺少的說明</li>
                        </ul>
                    </div>
                </div>
                <!-- / 文章 -->
                <!-- 文章 -->
                <div class="ts basic segment">
                    <!-- 標題 -->
                    <h2 class="ts dividing header">
                        v4.2.0
                    </h2>
                    <!-- / 標題 -->
                    <div class="ts large compact basic fitted secondary message">
                        <div class="header">全新功能上線</div>
                        <ul>
                            <li>新增「分類」頁面，依照 UNIQLO 與 GU 官網的商品分類瀏覽</li>
                            <li>搜尋框支援中文關鍵字，直接在站內找商品，不再跳到 Google</li>
                            <li>新增「收藏」功能，按下商品上的愛心就能收藏，清單存在這台裝置的瀏覽器裡</li>
                        </ul>
                        <div class="header">功能優化</div>
                        <ul>
                            <li>列表頁可以依價格由低到高排序，也能在清單裡搜尋、用標籤篩選</li>
                            <li>首頁新增限時特價、新品上市、熱門穿搭三個區塊</li>
                            <li>商品頁新增章節選單與麵包屑，快速跳到想看的段落</li>
                        </ul>
                    </div>
                </div>
                <!-- / 文章 -->
                <!-- 文章 -->
                <div class="ts basic segment">
                    <!-- 標題 -->
                    <h2 class="ts dividing header">
                        v4.1.0
                    </h2>
                    <!-- / 標題 -->
                    <div class="ts large compact basic fitted secondary message">
                        <div class="header">全新功能上線</div>
                        <ul>
                            <li>新增「熱門瀏覽」排行榜，即時掌握最新潮流動向</li>
                            <li>新增「瀏覽 TOP」、「穿搭 TOP」標籤，快速辨識高人氣商品</li>
                        </ul>
                        <div class="header">功能優化</div>
                        <ul>
                            <li>更新商品卡片視覺設計，資訊呈現更直覺清晰</li>
                            <li>提升列表載入速度</li>
                        </ul>
                    </div>
                </div>
                <!-- / 文章 -->
                <!-- 文章 -->
                <div class="ts basic segment">
                    <!-- 標題 -->
                    <h2 class="ts dividing header">
                        v4.0.0
                    </h2>
                    <!-- / 標題 -->
                    <div class="ts large compact basic fitted secondary message">
                        <div class="header">更新系統</div>
                        <ul>
                            <li>重新支援全新 UNIQLO 與 GU 官網！</li>
                            <li>因應新版圖片，調整網站的預設圖片比例</li>
                        </ul>
                    </div>
                </div>
                <!-- / 文章 -->
                <!-- 文章 -->
                <div class="ts basic segment">
                    <!-- 標題 -->
                    <h2 class="ts dividing header">
                        v3.4.0
                    </h2>
                    <!-- / 標題 -->
                    <div class="ts large compact basic fitted secondary message">
                        <div class="header">移除功能</div>
                        <ul>
                            <li>太多噁心廣告，移除商品頁中的 DISQUS 留言板</li>
                        </ul>
                    </div>
                </div>
                <!-- / 文章 -->
                <!-- 文章 -->
                <div class="ts basic segment">
                    <!-- 標題 -->
                    <h2 class="ts dividing header">
                        v3.3.0
                    </h2>
                    <!-- / 標題 -->
                    <div class="ts large compact basic fitted secondary message">
                        <div class="header">新增功能</div>
                        <ul>
                            <li>增加全新「歷史新低價」標籤，生火生更旺！🔥（特價商品不顯示）</li>
                            <li>列表頁新增品牌篩選功能，更容易找到需要的商品了 👀</li>
                            <li>為了協助網站持續經營，商品頁新增小小廣告區塊，歡迎意見回饋</li>
                        </ul>
                        <div class="header">修復功能</div>
                        <ul>
                            <li>已修復多數不完整的商品描述</li>
                        </ul>
                        <div class="header">待修復</div>
                        <ul>
                            <li>小克的心 💔😔</li>
                        </ul>
                    </div>
                </div>
                <!-- / 文章 -->
                <!-- 文章 -->
                <div class="ts basic segment">
                    <!-- 標題 -->
                    <h2 class="ts dividing header">
                        v3.2.1
                    </h2>
                    <!-- / 標題 -->
                    <div class="ts large compact basic fitted secondary message">
                        <div class="header">修復功能</div>
                        <ul>
                            <li>GU 商品現在可以正常顯示 StyleHint 頁面了</li>
                        </ul>
                    </div>
                </div>
                <!-- / 文章 -->
                <!-- 文章 -->
                <div class="ts basic segment">
                    <!-- 標題 -->
                    <h2 class="ts dividing header">
                        v3.2.0
                    </h2>
                    <!-- / 標題 -->
                    <div class="ts large compact basic fitted secondary message">
                        <div class="header">新增功能</div>
                        <ul>
                            <li>商品頁新增「經常搭配商品」區塊</li>
                        </ul>
                    </div>
                </div>
                <!-- / 文章 -->
                <!-- 文章 -->
                <div class="ts basic segment">
                    <!-- 標題 -->
                    <h2 class="ts dividing header">
                        v3.1.0
                    </h2>
                    <!-- / 標題 -->
                    <div class="ts large compact basic fitted secondary message">
                        <div class="header">更新功能</div>
                        <ul>
                            <li>陸續加入 GU StyleHint 網友穿搭照</li>
                        </ul>
                    </div>
                </div>
                <!-- / 文章 -->
                <!-- 文章 -->
                <div class="ts basic segment">
                    <!-- 標題 -->
                    <h2 class="ts dividing header">
                        v3.0.0
                    </h2>
                    <!-- / 標題 -->
                    <div class="ts large compact basic fitted secondary message">
                        <div class="header">新增功能</div>
                        <ul>
                            <li>新增日本熱門評論商品列表</li>
                            <li>商品頁顯示日本商品相關資訊、圖片、影片</li>
                        </ul>
                        <div class="header">更新功能</div>
                        <ul>
                            <li>StyleHint 卡片明確標示日本版與美國版</li>
                        </ul>
                    </div>
                </div>
                <!-- / 文章 -->
                <!-- 文章 -->
                <div class="ts basic segment">
                    <!-- 標題 -->
                    <h2 class="ts dividing header">
                        v2.16.0
                    </h2>
                    <!-- / 標題 -->
                    <div class="ts large compact basic fitted secondary message">
                        <div class="header">更新功能</div>
                        <ul>
                            <li>列表頁現在會排除已售罄的商品了</li>
                            <li>商品頁最多顯示六個延伸商品，以提升瀏覽體驗</li>
                        </ul>
                        <div class="header">修復錯誤</div>
                        <ul>
                            <li>修正全站圖片因 lazy loading 造成滾動時版面配置位移的問題</li>
                        </ul>
                    </div>
                </div>
                <!-- / 文章 -->
                <!-- 文章 -->
                <div class="ts basic segment">
                    <!-- 標題 -->
                    <h2 class="ts dividing header">
                        v2.15.0
                    </h2>
                    <!-- / 標題 -->
                    <div class="ts large compact basic fitted secondary message">
                        <div class="header">更新功能</div>
                        <ul>
                            <li>調整熱門評論列表的商品數量</li>
                        </ul>
                    </div>
                </div>
                <!-- / 文章 -->
                <!-- 文章 -->
                <div class="ts basic segment">
                    <!-- 標題 -->
                    <h2 class="ts dividing header">
                        v2.14.0
                    </h2>
                    <!-- / 標題 -->
                    <div class="ts large compact basic fitted secondary message">
                        <div class="header">新增功能</div>
                        <ul>
                            <li>新增回到頁首的按鈕</li>
                            <li>列表頁加上如何排序的描述</li>
                        </ul>
                        <div class="header">更新功能</div>
                        <ul>
                            <li>調整熱門評論、熱門穿搭列表呈現的商品數量</li>
                            <li>StyleHint 陸續加入台灣店員穿搭照</li>
                        </ul>
                    </div>
                </div>
                <!-- / 文章 -->
                <!-- 文章 -->
                <div class="ts basic segment">
                    <!-- 標題 -->
                    <h2 class="ts dividing header">
                        v2.13.0
                    </h2>
                    <!-- / 標題 -->
                    <div class="ts large compact basic fitted secondary message">
                        <div class="header">更新功能</div>
                        <ul>
                            <li>StyleHint 陸續加入台灣店員穿搭照</li>
                            <li>StyleHint 超連結改指向官網，而不是 stylehint.com</li>
                        </ul>
                    </div>
                </div>
                <!-- / 文章 -->
                <!-- 文章 -->
                <div class="ts basic segment">
                    <!-- 標題 -->
                    <h2 class="ts dividing header">
                        v2.12.0
                    </h2>
                    <!-- / 標題 -->
                    <div class="ts large compact basic fitted secondary message">
                        <div class="header">新增功能</div>
                        <ul>
                            <li>產品頁新增商品實照區塊，目前先增加同商品的各種顏色實照</li>
                        </ul>
                        <div class="header">更新功能</div>
                        <ul>
                            <li>列表中卡片價目現在更清晰了</li>
                            <li>改善產品敘述的內容呈現，去除了一些雜訊</li>
                        </ul>
                        <div class="header">修復功能</div>
                        <ul>
                            <li>隱藏 DISQUS 噁心的廣告</li>
                        </ul>
                    </div>
                </div>
                <!-- / 文章 -->
                <!-- 文章 -->
                <div class="ts basic segment">
                    <!-- 標題 -->
                    <h2 class="ts dividing header">
                        v2.11.0
                    </h2>
                    <!-- / 標題 -->
                    <div class="ts large compact basic fitted secondary message">
                        <div class="header">新增功能</div>
                        <ul>
                            <li>新增熱門穿搭列表，來看看最多人穿搭的商品有哪些吧！</li>
                        </ul>
                    </div>
                </div>
                <!-- / 文章 -->
                <!-- 文章 -->
                <div class="ts basic segment">
                    <!-- 標題 -->
                    <h2 class="ts dividing header">
                        v2.10.0
                    </h2>
                    <!-- / 標題 -->
                    <div class="ts large compact basic fitted secondary message">
                        <div class="header">新增功能</div>
                        <ul>
                            <li>網友穿搭頁全新登場！</li>
                        </ul>
                        <div class="header">修復錯誤</div>
                        <ul>
                            <li>修正 GU 商品編號無法搜尋的問題</li>
                            <li>修正多個商品編號無法正確顯示搜尋結果的問題</li>
                        </ul>
                    </div>
                </div>
                <!-- / 文章 -->
                <!-- 文章 -->
                <div class="ts basic segment">
                    <!-- 標題 -->
                    <h2 class="ts dividing header">
                        v2.9.0
                    </h2>
                    <!-- / 標題 -->
                    <div class="ts large compact basic fitted secondary message">
                        <div class="header">更新功能</div>
                        <ul>
                            <li>調整期間限定特價排序方式為：降價幅度多至少 → 評論人數多至少 → 評分高至低 → 商品新至舊</li>
                        </ul>
                    </div>
                </div>
                <!-- / 文章 -->
                <!-- 文章 -->
                <div class="ts basic segment">
                    <!-- 標題 -->
                    <h2 class="ts dividing header">
                        v2.8.0
                    </h2>
                    <!-- / 標題 -->
                    <div class="ts large compact basic fitted secondary message">
                        <div class="header">新增功能</div>
                        <ul>
                            <li>新增網友穿搭</li>
                        </ul>
                    </div>
                </div>
                <!-- / 文章 -->
                <!-- 文章 -->
                <div class="ts basic segment">
                    <!-- 標題 -->
                    <h2 class="ts dividing header">
                        v2.7.0
                    </h2>
                    <!-- / 標題 -->
                    <div class="ts large compact basic fitted secondary message">
                        <div class="header">新增功能</div>
                        <ul>
                            <li>新增關鍵字搜尋功能</li>
                        </ul>
                    </div>
                </div>
                <!-- / 文章 -->
                <!-- 文章 -->
                <div class="ts basic segment">
                    <!-- 標題 -->
                    <h2 class="ts dividing header">
                        v2.6.0
                    </h2>
                    <!-- / 標題 -->
                    <div class="ts large compact basic fitted secondary message">
                        <div class="header">新增功能</div>
                        <ul>
                            <li>開始支援 GU 商品了，歡迎提供建議與意見！</li>
                        </ul>
                    </div>
                </div>
                <!-- / 文章 -->
                <!-- 文章 -->
                <div class="ts basic segment">
                    <!-- 標題 -->
                    <h2 class="ts dividing header">
                        v2.5.0
                    </h2>
                    <!-- / 標題 -->
                    <div class="ts large compact basic fitted secondary message">
                        <div class="header">新增功能</div>
                        <ul>
                            <li>新增「網路限定特價」標籤</li>
                        </ul>
                    </div>
                </div>
                <!-- / 文章 -->
                <!-- 文章 -->
                <div class="ts basic segment">
                    <!-- 標題 -->
                    <h2 class="ts dividing header">
                        v2.4.0
                    </h2>
                    <!-- / 標題 -->
                    <div class="ts large compact basic fitted secondary message">
                        <div class="header">新增功能</div>
                        <ul>
                            <li>商品頁新增精選穿搭區塊</li>
                            <li>新增「APP 限定特價」標籤</li>
                            <li>網站開放支援 Discord 與 Pinterest 取得資料</li>
                        </ul>
                        <div class="header">更新功能</div>
                        <ul>
                            <li>首頁的 footer 現在會置底了（終於！特別感謝 Wama 貢獻）</li>
                            <li>提升商品頁載入速度與體驗</li>
                        </ul>
                    </div>
                </div>
                <!-- / 文章 -->
                <!-- 文章 -->
                <div class="ts basic segment">
                    <!-- 標題 -->
                    <h2 class="ts dividing header">
                        v2.3.0
                    </h2>
                    <!-- / 標題 -->
                    <div class="ts large compact basic fitted secondary message">
                        <div class="header">新增功能</div>
                        <ul>
                            <li>舊系統商品頁新增提示，並盡可能引導至新系統的最新內容</li>
                            <li>新系統商品頁提供舊系統商品列表，以便比較價格</li>
                            <li>搜尋頁現在會顯示更完整的舊系統延伸商品</li>
                        </ul>
                        <div class="header">更新功能</div>
                        <ul>
                            <li>舊系統卡片不顯示圖片，以因應 UNIQLO 移除舊系統商品圖</li>
                            <li>若商品同時存在於新舊系統，則舊系統商品頁大圖替換成新系統的商品圖</li>
                            <li>修正部分頁面爆版問題</li>
                        </ul>
                    </div>
                </div>
                <!-- / 文章 -->
                <!-- 文章 -->
                <div class="ts basic segment">
                    <!-- 標題 -->
                    <h2 class="ts dividing header">
                        v2.2.0
                    </h2>
                    <!-- / 標題 -->
                    <div class="ts large compact basic fitted secondary message">
                        <div class="header">新增功能</div>
                        <ul>
                            <li>新增特價商品列表</li>
                            <li>新增熱門評論商品列表</li>
                            <li>新增新款商品列表</li>
                            <li>新增即將上市商品列表</li>
                            <li>新增合購優惠商品列表</li>
                            <li>新增網路獨家販售商品列表</li>
                        </ul>
                    </div>
                </div>
                <!-- / 文章 -->
                <!-- 文章 -->
                <div class="ts basic segment">
                    <!-- 標題 -->
                    <h2 class="ts dividing header">
                        v2.1.0
                    </h2>
                    <!-- / 標題 -->
                    <div class="ts large compact basic fitted secondary message">
                        <div class="header">新增功能</div>
                        <ul>
                            <li>新增期間限定特價商品列表</li>
                        </ul>
                    </div>
                </div>
                <!-- / 文章 -->
                <!-- 文章 -->
                <div class="ts basic segment">
                    <!-- 標題 -->
                    <h2 class="ts dividing header">
                        v2.0.0
                    </h2>
                    <!-- / 標題 -->
                    <div class="ts large compact basic fitted secondary message">
                        <div class="header">新增功能</div>
                        <ul>
                            <li>千呼萬喚，全新支援新版 UNIQLO 官網！</li>
                            <li>任何建議與回饋，歡迎在此頁留言，您的互動是我維護的最大動力 💪</li>
                        </ul>
                        <div class="header">已知限制</div>
                        <ul>
                            <li>目前僅先提供搜尋商品編號，後續會繼續擴充各式列表</li>
                            <li>目前商品頁僅提供簡介、評論數、歷史價格等資訊</li>
                            <li>新版上線前的歷史價格為不規律手動抓取匯入，資料僅供參考</li>
                        </ul>
                        <div class="header">預計下一版提供</div>
                        <ul>
                            <li>各式商品列表</li>
                            <li>商品頁擴充更多內容</li>
                            <li>感謝大家耐心等候 🙏</li>
                        </ul>
                    </div>
                </div>
                <!-- / 文章 -->
                <!-- 文章 -->
                <div class="ts basic segment">
                    <!-- 標題 -->
                    <h2 class="ts dividing header">
                        v1.35.1
                    </h2>
                    <!-- / 標題 -->
                    <div class="ts large compact basic fitted secondary message">
                        <div class="header">新增公告</div>
                        <ul>
                            <li>本站尚未支援新版 UNIQLO 官網，目前網站內容皆為過往資訊，部分功能亦受到限制，敬請見諒。</li>
                        </ul>
                    </div>
                </div>
                <!-- / 文章 -->
                <!-- 文章 -->
                <div class="ts basic segment">
                    <!-- 標題 -->
                    <h2 class="ts dividing header">
                        v1.34.0
                    </h2>
                    <!-- / 標題 -->
                    <div class="ts large compact basic fitted secondary message">
                        <div class="header">新增功能</div>
                        <ul>
                            <li>新增商品評論區，歡迎大家一起來討論</li>
                        </ul>
                    </div>
                    <div class="ts large compact basic fitted secondary message">
                        <div class="header">更新功能</div>
                        <ul>
                            <li>歷史價位全新升級！現在範圍更大更好讀了</li>
                            <li>歷史價位對於手機版更友善，手指點選空白區域也可拖曳指標</li>
                            <li>現在商品排序會針對熱門評論商品優先了</li>
                        </ul>
                    </div>
                </div>
                <!-- / 文章 -->
                <!-- 文章 -->
                <div class="ts basic segment">
                    <!-- 標題 -->
                    <h2 class="ts dividing header">
                        v1.32.0
                    </h2>
                    <!-- / 標題 -->
                    <div class="ts large compact basic fitted secondary message">
                        <div class="header">新增功能</div>
                        <ul>
                            <li>社群網站上的描述可以看到評價資訊了</li>
                        </ul>
                    </div>
                </div>
                <!-- / 文章 -->
                <!-- 文章 -->
                <div class="ts basic segment">
                    <!-- 標題 -->
                    <h2 class="ts dividing header">
                        v1.31.0
                    </h2>
                    <!-- / 標題 -->
                    <div class="ts large compact basic fitted secondary message">
                        <div class="header">新增功能</div>
                        <ul>
                            <li>加入了更新日誌頁！（就是這頁啦）</li>
                            <li>精選穿搭的照片現在更大了！（使用 Styling Book 手機版提供的版本）</li>
                            <li>新增了評價資訊，在卡片與產品頁中顯示星等與評論數</li>
                            <li>頁尾變得更 fancy 了</li>
                            <li>如果搜尋的產品不存在，可以繼續在搜尋列尋找其他產品</li>
                        </ul>
                    </div>
                    <div class="ts large compact basic fitted secondary message">
                        <div class="header">修復錯誤</div>
                        <ul>
                            <li>搜尋列如果忘記打產品編號不會出錯了</li>
                        </ul>
                    </div>
                </div>
                <!-- / 文章 -->
            </div>
            <!-- / 左側區塊 -->

            <!-- 留白 -->
            <div class="one wide column"></div>

            <!-- 右側區塊 -->
            <div class="seven wide column">
                <!-- 側邊區塊 -->
                <div class="ts basic segment">
                    <h4 class="ts header">有建議或想法嗎？</h4>
                    <div id="disqus_thread"></div>
                    <script>
                        (function() { // DON'T EDIT BELOW THIS LINE
                            var d = document,
                                s = d.createElement('script');
                            s.src = 'https://uq-sou-xun.disqus.com/embed.js';
                            s.setAttribute('data-timestamp', +new Date());
                            (d.head || d.body).appendChild(s);
                        })();
                    </script>
                    <noscript>Please enable JavaScript to view the <a href="https://disqus.com/?ref_noscript">comments
                            powered by Disqus.</a></noscript>
                </div>
                <!-- / 側邊區塊 -->
            </div>
            <!-- / 右側區塊 -->
        </div>
    </div>
@endsection

@section('css')
    <style>
        #disqus_thread>iframe[sandbox] {
            display: none !important
        }
    </style>
@endsection
