<?php
/**
 * _i18n.php — All 16 Official Languages of Zimbabwe (Constitution Section 6)
 * for server-side Exornet conversational greetings, 5-band risk index & safety guidance.
 */

function exr_supported_languages(): array {
    return [
        'en'  => 'English',
        'sn'  => 'Shona (ChiShona)',
        'nd'  => 'Ndebele (IsiNdebele)',
        'ny'  => 'Chewa (Chichewa)',
        'bw'  => 'Chibarwe',
        'kck' => 'Kalanga (Tjikalanga)',
        'kqz' => 'Koisan (Tjwao)',
        'nmq' => 'Nambya (Chinambya)',
        'ndc' => 'Ndau (Chindau)',
        'ts'  => 'Shangani (Xichangana)',
        'zsl' => 'Sign Language (ZSL Visual)',
        'st'  => 'Sotho (Sesotho)',
        'toi' => 'Tonga (Chitonga)',
        'tn'  => 'Tswana (Setswana)',
        've'  => 'Venda (Tshivenda)',
        'xh'  => 'Xhosa (IsiXhosa)',
    ];
}

function exr_normalize_lang(string $raw): string {
    $code = strtolower(trim($raw));
    $all = exr_supported_languages();
    return isset($all[$code]) ? $code : 'en';
}

function exr_localized_greeting(string $lang, string $mode, string $userName = ''): string {
    $w = $userName !== '' ? " {$userName}" : '';
    $scam = ($mode === 'scam');
    $map = [
        'en'  => $scam ? "Hey{$w}! Paste any suspicious SMS, link, or +263 number—or tell me what happened and I'll check the risk." : "Hey{$w}! Share a barcode, batch code, serial, or tell me about the drink, cream, or medicine.",
        'sn'  => $scam ? "Mhoro{$w}! Tumira meseji, link, kana nhamba iri kukupa fungidziro ndikutarisire." : "Mhoro{$w}! Tumira barcode, batch code, kana zita rechigadzirwa chaunoda kuongorora.",
        'nd'  => $scam ? "Sawubona{$w}! Thumela umlayezo, inombolo, kumbe i-link ekusolisayo ukuze ngiyihlole." : "Sawubona{$w}! Faka i-barcode, i-batch code, kumbe igama lempahla ofuna ukuyihlola.",
        'ny'  => $scam ? "Moni{$w}! Tumizani uthenga, nambala, kapena link yomwe mukukaikira kuti ndifufuze." : "Moni{$w}! Lembani barcode, batch code, kapena dzina la chinthu chomwe mukufuna kutsimikiza.",
        'bw'  => $scam ? "Moni{$w}! Tumizani mphanga, nambala, kapena link yakupenyesa ndione njodzi yacho." : "Moni{$w}! Nyora barcode, batch code, kapena dzina rechinwa kana mankhwara ndione chokwadi.",
        'kck' => $scam ? "Dumilani{$w}! Tumilani shoko, namba, kana link inokupani kunyongana ndiyilinge." : "Dumilani{$w}! Nyolani barcode, batch code, kana zina rechinhu chamunoda kulingisisa.",
        'kqz' => $scam ? "ǁKhao{$w}! Share the suspicious SMS, link, or +263 number and Exornet will check the risk." : "ǁKhao{$w}! Share the barcode, batch code, or product name and Exornet will check it.",
        'nmq' => $scam ? "Kuwana{$w}! Tumilani mlayezo, namba, kana link inokushamisa ndikulingilire." : "Kuwana{$w}! Tumilani barcode, batch code, kana zina lechinhu chawakagula ndichilinge.",
        'ndc' => $scam ? "Mhoroi{$w}! Tumirai masoko, namba, kana link iri kumupa kubvunza ndimuongororere." : "Mhoroi{$w}! Tumirai barcode, batch code, kana zina rechigadzirwa chamunoda kuongorora.",
        'ts'  => $scam ? "Avuxeni{$w}! Rhumela hungu, nomboro, kumbe link leyi ku kanakanisaka ndzi yi kambela." : "Avuxeni{$w}! Tsala barcode, batch code, kumbe vito ra xitirhisiwa leswaku ndzi xi kambela.",
        'zsl' => $scam ? "👋 Hello{$w}! [ZSL Visual Mode] 📩 Paste SMS or 🖼️ attach screenshot → 🎨 See color risk meter." : "👋 Hello{$w}! [ZSL Visual Mode] 📦 Type barcode/batch or 📷 attach photo → 🎨 See color safety meter.",
        'st'  => $scam ? "Dumela{$w}! Romela molaetsa, nomoro, kapa link e u belaetsang hore ke e hlahlobe." : "Dumela{$w}! Kenya barcode, batch code, kapa lebitso la sehlahisoa seo u batlang ho se hlahloba.",
        'toi' => $scam ? "Mwabuka buti{$w}! Tuma mulumbe, namba, na link iikukatazya kutegwa ndilange-lange." : "Mwabuka buti{$w}! Lemba barcode, batch code, na izina lyacintu ncoyanda kulingula.",
        'tn'  => $scam ? "Dumela{$w}! Romela molaetsa, nomoro, kgotsa link e e go belaesang gore ke e tlhatlhobe." : "Dumela{$w}! Tsenya barcode, batch code, kgotsa leina la sekgwa/seno se o batlang go se tlhatlhoba.",
        've'  => $scam ? "Ndaa / Aa{$w}! Rumelani mulaedza, nomboro, kana link ine ya vha timatima ndi i sedzulusa." : "Ndaa / Aa{$w}! Nwalani barcode, batch code, kana dzina la tshibveledzwa ndi tshi sedzulusa.",
        'xh'  => $scam ? "Molo{$w}! Thumela umyalezo, inombolo, okanye ilink ekukrokrisayo ukuze ndiyihlole." : "Molo{$w}! Faka ibarcode, ibatch code, okanye igama lemveliso ofuna ukuyiqinisekisa.",
    ];
    return $map[$lang] ?? $map['en'];
}

function exr_localized_guidance(string $lang, string $kind, int $risk): string {
    $tier = $risk >= 60 ? 'high' : ($risk >= 25 ? 'mid' : 'low');

    $scamMap = [
        'en' => [
            'high' => 'Strong signs of a wallet or phishing trap. Keep your EcoCash PIN and OTP private.',
            'mid'  => 'A few signals look unusual. Confirm directly via official 111 or 114 before acting.',
            'low'  => 'Looks safe to read—still never share your EcoCash PIN or OTP with anyone.',
        ],
        'sn' => [
            'high' => 'Zviratidzo zvine simba zvekuti iyi inogona kuva nzira yembavha. Chengetedza PIN neOTP yako.',
            'mid'  => 'Pane zvimwe zvisina kujeka. Bvunza Econet (111) kana EcoCash (114) usati waita chinhu.',
            'low'  => 'Meseji iyi inoratidza yakachengeteka—asi usambofa wakapa munhu PIN kana OTP yako.',
        ],
        'nd' => [
            'high' => 'Kulezimpawu eziqinileyo zomkhonyovu. Gcina i-PIN le-OTP yakho kuyimfihlo.',
            'mid'  => 'Kulokuthile okungacacanga. Qinisekisa ku-Econet (111) kumbe EcoCash (114) kuqala.',
            'low'  => 'Umlayezo lo ukhanya uphephile—kodwa ungaze unike muntu i-PIN kumbe i-OTP yakho.',
        ],
        'ny' => [
            'high' => 'Zizindikiro zamphamvu za chinyengo. Musagawane PIN kapena OTP yanu ndi aliyense.',
            'mid'  => 'Pali zina zokayikitsa. Tsimikizani pa 111 kapena 114 musanachite chilichonse.',
            'low'  => 'Uthengawu ukuwoneka bwino—koma musapereke PIN kapena OTP yanu kwa wina aliyense.',
        ],
        'bw' => [
            'high' => 'Zizindikiro zikulu za unyengeri. Musapereke PIN kapena OTP yanu kuli munthu.',
            'mid'  => 'Pali zina zisina kujeka. Bvunzani pa 111 kapena 114 musati muitire chinhu.',
            'low'  => 'Mphanga iyi inowoneka bwino—asi musapereke PIN yanu kuli munthu.',
        ],
        'kck' => [
            'high' => 'Zilaidzo zikulu dzekuti kunga ba chinyengo. Chengetani PIN neOTP yenyu.',
            'mid'  => 'Kuna zingwe zisingajeke. Buzani Econet (111) kana EcoCash (114) musati mwa ita chinhu.',
            'low'  => 'Shoko ili linoboneka lakachengeteka—asi musapane PIN yenyu kune unwe.',
        ],
        'kqz' => [
            'high' => 'High scam risk detected. Do not share your PIN, OTP, or tap suspicious links.',
            'mid'  => 'Some details look uncertain. Check directly with 111 or 114 before sending money.',
            'low'  => 'Low scam signs spotted. Always keep your EcoCash PIN private.',
        ],
        'nmq' => [
            'high' => 'Kuli zilaidzo zikulu zyabunyengo. Musape muntu PIN kana OTP yenyu.',
            'mid'  => 'Kuli zimwe zisina kujeka. Buzani pa 111 kana 114 musati mwatumila mali.',
            'low'  => 'Mlayezo uyu unowoneka wakachengeteka—musape muntu PIN yenyu.',
        ],
        'ndc' => [
            'high' => 'Zviratidzo zvakakura zvekuti iyi ingava nzira yembavha. Musape munhu PIN kana OTP.',
            'mid'  => 'Kune zvimwe zvisina kujeka. Bvunzai pa 111 kana 114 musati maita chinhu.',
            'low'  => 'Masoko aya anoratidza akachengeteka—asi chengetedzai PIN yenyu nguva dzese.',
        ],
        'ts' => [
            'high' => 'Ku na swikombiso swa vukanganyisi. U nga nyiki munhu PIN kumbe OTP ya wena.',
            'mid'  => 'Ku na swin’wana leswi nga twisisekiki. Kambela eka 111 kumbe 114 u nga si endla nchumu.',
            'low'  => 'Hungu leri ri vonaka ri hlayisekile—kambe u nga tshuki u avelana hi PIN ya wena.',
        ],
        'zsl' => [
            'high' => '🔴 HIGH RISK — 🚫 Do NOT tap link • 🚫 Do NOT share PIN/OTP • 📞 Dial *151# yourself.',
            'mid'  => '🟡 CAUTION — ⏸️ Pause first • 📞 Confirm directly on 111 or 114.',
            'low'  => '🟢 LOW RISK — ✅ Looks normal • 🔒 Always keep your PIN secret.',
        ],
        'st' => [
            'high' => 'Ho na le matshwao a matla a bomenemene. Se ke wa arolelana PIN kapa OTP ya hao.',
            'mid'  => 'Ho na le lintho tse sa hlakang. Netefatsa ho 111 kapa 114 pele u etsa letho.',
            'low'  => 'Molaetsa ona o bonahala o bolokehile—empa u se ke ua fana ka PIN ya hao.',
        ],
        'toi' => [
            'high' => 'Kuli zitondezyo zipati zyabubeji. Utapi muntu PIN na OTP yako.',
            'mid'  => 'Kuli zintu zimwi zitamvwigwi kabotu. Buzya kuli 111 na 114 katanacita cintu.',
            'low'  => 'Mulumbe oyu ulibonya kabotu—pele utapi muntu PIN yako.',
        ],
        'tn' => [
            'high' => 'Go na le matshwao a magolo a tsietso. O se ka wa neela ope PIN kgotsa OTP ya gago.',
            'mid'  => 'Go na le dingwe tse di sa tlhomamang. Netefatsa kwa 111 kgotsa 114 pele o dira sepe.',
            'low'  => 'Molaetsa o lebega o babalesegile—fela o se ka wa abelana ka PIN ya gago.',
        ],
        've' => [
            'high' => 'Hu na tswayo khulwane dza vhufhura. Ni songo nea muthu PIN kana OTP yanu.',
            'mid'  => 'Hu na zwinwe zwine zwa timatima. Khwathisedzani kha 111 kana 114 ni sa athu ita tshithu.',
            'low'  => 'Mulaedza uyu u vhonala wo tsireledzea—fhedzi ni songo nea muthu PIN yanu.',
        ],
        'xh' => [
            'high' => 'Kukho iimpawu eziqinileyo zobuqhophololo. Musa ukwabelana nge-PIN okanye i-OTP yakho.',
            'mid'  => 'Kukho okungacacanga. Qinisekisa ku-111 okanye ku-114 phambi kokuba wenze nantoni na.',
            'low'  => 'Lo myalezo ubonakala ukhuselekile—kodwa ungaze unike nabani na i-PIN yakho.',
        ],
    ];

    $prodMap = [
        'en' => [
            'high' => 'Multiple counterfeit or safety warning signs flagged. Avoid consuming or applying this item.',
            'mid'  => 'Some details could not be matched. Inspect the seal, print, and expiry closely.',
            'low'  => 'Barcode math, lot format, and unit checks look consistent with genuine supply.',
        ],
        'sn' => [
            'high' => 'Pane zviratidzo zvekuti chigadzirwa ichi chinogona kuva chemanyepo kana chine njodzi. Usachishandise.',
            'mid'  => 'Zvimwe zviratidzo hazvina kunyatsoenderana. Nyatsotarisa chisimbiso usati washandisa.',
            'low'  => 'Barcode nebatch code zvinoenderana nemitemo yechigadzirwa chaicho.',
        ],
        'nd' => [
            'high' => 'Kulezimpawu zokuthi impahla le ingaba ngeyokuzenzisa kumbe iyingozi. Ungayisebenzisi.',
            'mid'  => 'Okunye akuzange kufane ngokugcweleyo. Hlola isivalo kuhle ungakasebenzisi.',
            'low'  => 'I-barcode le-batch code kuhambelana lempahla eqondileyo.',
        ],
        'ny' => [
            'high' => 'Zizindikiro za chinthu chachinyengo kapena choopsa zapezeka. Musachigwiritse ntchito.',
            'mid'  => 'Zina sizinafanane bwino. Yang’anani chivundikiro ndi tsiku lotha ntchito.',
            'low'  => 'Barcode ndi batch code zikugwirizana ndi zinthu zenizeni.',
        ],
        'bw' => [
            'high' => 'Zizindikiro za chigadzirwa cha unyengeri kana chine njodzi. Musachishandise.',
            'mid'  => 'Zina zisina kuenderana bwino. Tarisani chivharo chisati chashandiswa.',
            'low'  => 'Barcode na batch code zinoenderana na chigadzirwa chaicho.',
        ],
        'kck' => [
            'high' => 'Kuna zilaidzo zekuti chinhu ichi chinga ba chemanyepo kana chine ngozi. Musachishandise.',
            'mid'  => 'Zingwe azizange dzifanane. Lingisisani chivhalo musati mwa shandisa.',
            'low'  => 'Barcode nebatch code dzinofanana nechinhu chacho chaicho.',
        ],
        'kqz' => [
            'high' => 'High counterfeit or safety risk found. Do not drink, eat, or apply this item.',
            'mid'  => 'Uncertain product match. Check the cap seal, printing, and seller carefully.',
            'low'  => 'Product barcode and batch look consistent with genuine supply.',
        ],
        'nmq' => [
            'high' => 'Kuli zilaidzo zyakuti chinhu ichi chinga ba chamanyepo. Musachinwe kana kuchishandisa.',
            'mid'  => 'Zimwe azizange zifanane. Lingililani chisimbiso musati mwashandisa.',
            'low'  => 'Barcode nebatch code zinoenderana nechinhu chaicho.',
        ],
        'ndc' => [
            'high' => 'Kune zviratidzo zvekuti chigadzirwa ichi chingava chemanyepo kana chine ngozi. Musachishandise.',
            'mid'  => 'Zvimwe hazvina kunyatsoenderana. Tarisai chisimbiso musati mashandisa.',
            'low'  => 'Barcode nebatch code zvinoenderana nechigadzirwa chakanaka.',
        ],
        'ts' => [
            'high' => 'Swikombiso swa vukanganyisi kumbe khombo swi kumiwile. U nga xi tirhisi.',
            'mid'  => 'Swin’wana a swi fambelani kahle. Kambela xipfalo ni matsalelo u nga si tirhisa.',
            'low'  => 'Barcode na batch code swi fambelana ni xitirhisiwa xa ntiyiso.',
        ],
        'zsl' => [
            'high' => '🔴 HIGH SAFETY RISK — 🚫 Do NOT drink or apply • 🧾 Keep receipt & bottle.',
            'mid'  => '🟡 CHECK SEAL — 🔍 Inspect cap glue, label print & expiry date first.',
            'low'  => '🟢 LIKELY GENUINE — ✅ Barcode & batch match • Inspect cap seal too.',
        ],
        'st' => [
            'high' => 'Ho fumanoe matshwao a sehlahisoa sa maiketsetso kapa kotsi. Se ke wa se sebelisa.',
            'mid'  => 'Lintho tse ling ha li a tsamaellana hantle. Hlahloba sekwahelo pele u se sebelisa.',
            'low'  => 'Barcode le batch code li tsamaellana le sehlahisoa sa nnete.',
        ],
        'toi' => [
            'high' => 'Kuli zitondezyo zyakuti cintu eci inga caba cabubeji na ciyosya. Utacibelesyi.',
            'mid'  => 'Zimwi tazyeendelani kabotu. Langa cisinkilo kabotu katanabelesya.',
            'low'  => 'Barcode a batch code zileendelana acintu cini-cini.',
        ],
        'tn' => [
            'high' => 'Go lemogilwe matshwao a kotsi kgotsa a maaka. O se ka wa se dirisa.',
            'mid'  => 'Dingwe ga di a nyalana sentle. Tlhatlhoba sekhurumelo pele o se dirisa.',
            'low'  => 'Barcode le batch code di nyalana le sehlahiswa sa nnete.',
        ],
        've' => [
            'high' => 'Ho wanala tswayo dza vhufhura kana khombo. Ni songo tshi shumisa.',
            'mid'  => 'Zwinwe a zwo ngo fana zwavhudi. Sedzulusani tshivalo ni sa athu shumisa.',
            'low'  => 'Barcode na batch code zwi a fana na tshibveledzwa tsha vhukuma.',
        ],
        'xh' => [
            'high' => 'Kukho iimpawu zokuba le mveliso ayiyonyani okanye iyingozi. Musa ukuyisebenzisa.',
            'mid'  => 'Ezinye iinkcukacha azihambelani. Hlola isiciko kunye noshicilelo phambi kokuyisebenzisa.',
            'low'  => 'Ibarcode kunye nebatch code zihambelana nemveliso yokoqobo.',
        ],
    ];

    $bank = ($kind === 'scam') ? $scamMap : $prodMap;
    return ($bank[$lang][$tier] ?? $bank['en'][$tier]);
}

