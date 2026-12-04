/**
 * exornet_i18n.js — All 16 Official Languages of Zimbabwe (Constitution Sec. 6)
 * Powers the global Globe Language Selector and instant client-side UI translation.
 */
(function () {
  const LANGUAGES = [
    { code: 'en',  short: 'EN',  name: 'English',        native: 'English' },
    { code: 'sn',  short: 'SN',  name: 'Shona',          native: 'ChiShona' },
    { code: 'nd',  short: 'ND',  name: 'Ndebele',        native: 'IsiNdebele' },
    { code: 'ny',  short: 'NY',  name: 'Chewa',          native: 'Chichewa' },
    { code: 'bw',  short: 'BW',  name: 'Chibarwe',       native: 'Chibarwe' },
    { code: 'kck', short: 'KCK', name: 'Kalanga',        native: 'Tjikalanga' },
    { code: 'kqz', short: 'KQZ', name: 'Koisan',         native: 'Tjwao / Koisan' },
    { code: 'nmq', short: 'NMQ', name: 'Nambya',         native: 'Chinambya' },
    { code: 'ndc', short: 'NDC', name: 'Ndau',           native: 'Chindau' },
    { code: 'ts',  short: 'TS',  name: 'Shangani',       native: 'Xichangana' },
    { code: 'zsl', short: 'ZSL', name: 'Sign Language',  native: 'ZSL (Visual Mode)' },
    { code: 'st',  short: 'ST',  name: 'Sotho',          native: 'Sesotho' },
    { code: 'toi', short: 'TOI', name: 'Tonga',          native: 'Chitonga' },
    { code: 'tn',  short: 'TN',  name: 'Tswana',         native: 'Setswana' },
    { code: 've',  short: 'VE',  name: 'Venda',          native: 'Tshivenda' },
    { code: 'xh',  short: 'XH',  name: 'Xhosa',          native: 'IsiXhosa' }
  ];

  const EN = {
    nav_demo: 'Live Demo',
    nav_plans: 'Plans',
    nav_video: 'Video',
    nav_deck: 'Slide Deck',
    nav_team: 'Team',
    hero_h1: 'Stop scams & fake goods before they cost you.',
    hero_lead: 'Exornet is Zimbabwe\'s consumer safety shield—check suspicious messages and verify drinks, cosmetics, or medicines in seconds across all 16 official languages.',
    cta_demo: 'Check a Message or Product →',
    cta_video: 'Watch Demo Video',
    cta_deck: 'Slide Deck',
    hub_title: 'Explore Exornet',
    about_title: 'Why Exornet exists',
    who_title: 'Designed for everyday Zimbabwe',
    team_title: 'Built by four builders',
    welcome_title: 'Welcome to EXORNET',
    welcome_sub: 'Check suspicious messages or verify everyday products in seconds—right here on our web app.',
    welcome_name_lbl: 'Your name (optional)',
    welcome_continue: 'Continue →',
    welcome_guest: 'Continue as Guest',
    chooser_title: 'What would you like to do today?',
    chooser_sub: 'Pick one below to start a quick, guided check.',
    choice_scam: 'Verify a Scam / Message',
    choice_scam_desc: 'Paste a suspicious EcoCash/Econet SMS, link, or attach a screenshot for an instant risk index.',
    choice_prod: 'Verify a Product',
    choice_prod_desc: 'Send a barcode, batch code, hologram serial, or product photo to check authenticity and safety.',
    video_title: 'Watch Exornet in Action',
    video_sub: 'A quick walkthrough of how everyday Zimbabweans check suspicious messages and verify products in seconds.'
  };

  const DICT = {
    en: EN,
    sn: {
      nav_demo: 'Edza Zvino', nav_video: 'Vhidhiyo', nav_deck: 'Mapeji', nav_team: 'Chikwata',
      hero_h1: 'Ongorora usati wavimba.',
      hero_lead: 'Wagamuchira meseji yeEcoCash kana Econet inokupa fungidziro? Hausi nechokwadi kuti chinwiwa, mafuta, kana mushonga ndizvo chaizvo? Ongorora nekukasika mumitauro yose 16 yeZimbabwe.',
      cta_demo: 'Vhura Edza Zvino →', cta_video: 'Tarisa Vhidhiyo', cta_deck: 'Mapeji Echirongwa',
      hub_title: 'Ongorora Exornet', about_title: 'Nei Exornet iripo', who_title: 'Yakagadzirirwa Zimbabwe yose', team_title: 'Yakavakwa nevavaki vana',
      welcome_title: 'Mauya ku EXORNET', welcome_sub: 'Ongorora mameseji anokupa fungidziro kana zvigadzirwa muma-second mashoma.',
      welcome_name_lbl: 'Zita rako (hazvisungiri)', welcome_continue: 'Enderera →', welcome_guest: 'Pinda seMuenzi',
      chooser_title: 'Unoda kuita sei nhasi?', chooser_sub: 'Sarudza chimwe pazasi utange kuongorora.',
      choice_scam: 'Ongorora Meseji / Mbavha', choice_scam_desc: 'Isa meseji yeEcoCash/Econet, link, kana screenshot uone chiyero chenjodzi.',
      choice_prod: 'Ongorora Chigadzirwa', choice_prod_desc: 'Tumira barcode, batch code, serial, kana mufananidzo uone chokwadi.',
      video_title: 'Tarisa Exornet Ichishanda', video_sub: 'Tsananguro pfupi yekushandisa Exornet kuongorora mameseji nezvigadzirwa.'
    },
    nd: {
      nav_demo: 'Linga Manje', nav_video: 'Ividiyo', nav_deck: 'Amakhasi', nav_team: 'Iqembu',
      hero_h1: 'Hlola ungakakholwa.',
      hero_lead: 'Uthole umlayezo we-EcoCash kumbe Econet okusolisayo? Awuqinisekanga ukuthi isinatho, amafutha, kumbe umuthi uqondile? Hlola masinya ngezindimi zonke ezingu-16 zeZimbabwe.',
      cta_demo: 'Vula i-Demo →', cta_video: 'Bukela Ividiyo', cta_deck: 'Amakhasi',
      hub_title: 'Hlola i-Exornet', about_title: 'Kungani kule-Exornet', who_title: 'Yenzelwe iZimbabwe yonke', team_title: 'Yakhiwe ngabakhi abane',
      welcome_title: 'Wamukelekile ku-EXORNET', welcome_sub: 'Hlola imilayezo esolisayo kumbe impahla yansuku zonke ngemizuzwana.',
      welcome_name_lbl: 'Ibizo lakho (akubophezeli)', welcome_continue: 'Qhubeka →', welcome_guest: 'Ngena njengesivakashi',
      chooser_title: 'Ufuna ukwenzani lamuhla?', chooser_sub: 'Khetha okukodwa ngaphansi ukuze uqale.',
      choice_scam: 'Hlola Umlayezo / Umkhonyovu', choice_scam_desc: 'Faka umlayezo we-EcoCash/Econet, i-link, kumbe i-screenshot ubone isilinganiso sengozi.',
      choice_prod: 'Hlola Impahla', choice_prod_desc: 'Thumela i-barcode, i-batch code, kumbe isithombe uhlole ubuqotho.',
      video_title: 'Bukela i-Exornet Isebenza', video_sub: 'Ukubona masinya indlela i-Exornet evikela ngayo abantu beZimbabwe.'
    },
    ny: {
      nav_demo: 'Yesani Tsopano', nav_video: 'Kanema', nav_deck: 'Zithunzi', nav_team: 'Gulu',
      hero_h1: 'Tsimikizani musanakhulupirire.',
      hero_lead: 'Mwalandira uthenga wokondedwa kapena wokuba wa EcoCash? Simukudziwa ngati chakumwa kapena mankhwala ndi enieni? Fufuzani mwachangu m’zilankhulo zonse 16 za Zimbabwe.',
      cta_demo: 'Tsegulani Demo →', cta_video: 'Onerani Kanema', cta_deck: 'Masilaidi',
      hub_title: 'Fufuzani Exornet', about_title: 'Chifukwa chake Exornet ilipo', who_title: 'Yopangidwira anthu aku Zimbabwe', team_title: 'Yopangidwa ndi anthu anayi',
      welcome_title: 'Takulandirani ku EXORNET', welcome_sub: 'Yang’anani mauthenga okayikitsa ndi katundu m’masekondi ochepa.',
      welcome_name_lbl: 'Dzina lanu (ngati mukufuna)', welcome_continue: 'Pitirizani →', welcome_guest: 'Lowani ngati Mlendo',
      chooser_title: 'Mukufuna kuchita chiyani lero?', chooser_sub: 'Sankhani chimodzi pansipa kuti muyambe.',
      choice_scam: 'Fufuzani Uthenga / Chinyengo', choice_scam_desc: 'Ikani SMS, link, kapena chithunzi kuti muone mulingo wa chiopsezo.',
      choice_prod: 'Tsimikizani Katundu', choice_prod_desc: 'Tumizani barcode, batch code, kapena chithunzi cha chakumwa kapena mafuta.',
      video_title: 'Onerani Exornet Ikugwira Ntchito', video_sub: 'Chitsanzo chachidule cha momwe Exornet imatetezera anthu.'
    },
    bw: {
      nav_demo: 'Yedzani Zvino', nav_video: 'Vhidhiyo', nav_deck: 'Mapeji', nav_team: 'Gulu',
      hero_h1: 'Onani chokwadi musati mwavimba.',
      hero_lead: 'Mwatambira mphanga ya EcoCash inokupenyesani? Onani chokwadi cha chinwa kana mankhwara mukukasika mumitauro yose 16 ya Zimbabwe.',
      cta_demo: 'Vhura Demo →', cta_video: 'Onani Vhidhiyo', cta_deck: 'Mapeji',
      hub_title: 'Onani Exornet', about_title: 'Chifukwa cha Exornet', who_title: 'Yaitirwa anthu a Zimbabwe', team_title: 'Yaitwa na anthu anayi',
      welcome_title: 'Mwalandirwa ku EXORNET', welcome_sub: 'Fufuzani mphanga dzinopenyesa na zvinhu zva nsiku dzose.',
      welcome_name_lbl: 'Dzina ranu (hazvisungiri)', welcome_continue: 'Pitirizani →', welcome_guest: 'Pinda seMuenzi',
      chooser_title: 'Munoda kuita chiyani nhasi?', chooser_sub: 'Sarudzani chimodzi pasi apa.',
      choice_scam: 'Fufuzani Mphanga / Unyengeri', choice_scam_desc: 'Isani SMS, link, kapena screenshot muone chiyero cha ngozi.',
      choice_prod: 'Onani Chigadzirwa', choice_prod_desc: 'Tumizani barcode, batch code, kapena chithunzi muone chokwadi.',
      video_title: 'Onani Exornet Ichishanda', video_sub: 'Tsananguro pfupi ya mashandiro a Exornet.'
    },
    kck: {
      nav_demo: 'Linga Zwino', nav_video: 'Vhidhiyo', nav_deck: 'Mapepha', nav_team: 'Tshigwata',
      hero_h1: 'Lingisisa usati watendeka.',
      hero_lead: 'Wa amuchila shoko leEcoCash linokunyongana? Lingisisa chinwiwa, mafuta, kana muti mumasekhondi mashomanana mumilimi yose 16 yeZimbabwe.',
      cta_demo: 'Vhula Demo →', cta_video: 'Linga Vhidhiyo', cta_deck: 'Mapepha',
      hub_title: 'Linga Exornet', about_title: 'Kuti ngenyi Exornet iripo', who_title: 'Yakabumbilwa Zimbabwe yose', team_title: 'Yakabumbiwa nebana',
      welcome_title: 'Wa amuchilwa ku EXORNET', welcome_sub: 'Lingisisa mashoko nezwigadzigwa mukukasika.',
      welcome_name_lbl: 'Zina lilo (a zwi bopeleli)', welcome_continue: 'Endelila →', welcome_guest: 'Pinda seMuenzi',
      chooser_title: 'Unoda kuita chini nasi?', chooser_sub: 'Shalula chimwe pasi apa utange.',
      choice_scam: 'Linga Shoko / Chinyengo', choice_scam_desc: 'Isa SMS, link, kana screenshot ubone chiyelo chengozi.',
      choice_prod: 'Linga Chinhu / Chigadzigwa', choice_prod_desc: 'Tumila barcode, batch code, kana chifananidzo ulinge chokwadi.',
      video_title: 'Linga Exornet Ichishanda', video_sub: 'Linga mashandilo eExornet mukuvikela vanhu.'
    },
    kqz: {
      nav_demo: 'Live Demo', nav_video: 'Video', nav_deck: 'Slide Deck', nav_team: 'Team',
      hero_h1: 'Check truth before you trust.',
      hero_lead: 'ǁKhao! Verify suspicious EcoCash/Econet messages and check drinks, creams, or medicines in seconds—supporting all 16 official languages of Zimbabwe, including Koisan (Tjwao).',
      cta_demo: 'Open Live Demo →', cta_video: 'Watch Demo Video', cta_deck: 'Slide Deck',
      hub_title: 'Explore Exornet (Koisan / Tjwao)', about_title: 'Why Exornet exists', who_title: 'Built for every community in Zimbabwe', team_title: 'Built by four builders',
      welcome_title: 'ǁKhao — Welcome to EXORNET', welcome_sub: 'Check suspicious messages and everyday products quickly in plain language.',
      welcome_name_lbl: 'Your name (optional)', welcome_continue: 'Continue →', welcome_guest: 'Continue as Guest',
      chooser_title: 'What would you like to check today?', chooser_sub: 'Choose an option below to start.',
      choice_scam: 'Verify a Scam / Message', choice_scam_desc: 'Paste an SMS, link, or screenshot to view a clear color risk index.',
      choice_prod: 'Verify a Product', choice_prod_desc: 'Send a barcode, batch code, or photo to check product authenticity.',
      video_title: 'Watch Exornet in Action', video_sub: 'See how Exornet protects consumers across Zimbabwe.'
    },
    nmq: {
      nav_demo: 'Linga Zwino', nav_video: 'Vhidhiyo', nav_deck: 'Mapeji', nav_team: 'Chikwata',
      hero_h1: 'Lingisisa usati wavimba.',
      hero_lead: 'Watambila mlayezo weEcoCash unokushamisa? Lingisisa chinwiwa kana muti mukukasika mumilimi yose 16 yeZimbabwe.',
      cta_demo: 'Vhula Demo →', cta_video: 'Linga Vhidhiyo', cta_deck: 'Mapeji',
      hub_title: 'Linga Exornet', about_title: 'Ngenyi Exornet iripo', who_title: 'Yakaitilwa Zimbabwe yose', team_title: 'Yakavakwa nebana',
      welcome_title: 'Kuwana ku EXORNET', welcome_sub: 'Linga milayezo inoshamisa nezvinhu zvansiku dzose.',
      welcome_name_lbl: 'Zina lako (hazvisungiri)', welcome_continue: 'Endelila →', welcome_guest: 'Pinda seMuenzi',
      chooser_title: 'Unoda kuita chini nhasi?', chooser_sub: 'Salula chimwe pasi apa.',
      choice_scam: 'Linga Mlayezo / Bunyengo', choice_scam_desc: 'Isa SMS, link, kana screenshot uone chiyelo chengozi.',
      choice_prod: 'Linga Chinhu', choice_prod_desc: 'Tumila barcode, batch code, kana chifananidzo ulinge chokwadi.',
      video_title: 'Linga Exornet Ichishanda', video_sub: 'Tsananguro pfupi yekushanda kweExornet.'
    },
    ndc: {
      nav_demo: 'Edzai Zvino', nav_video: 'Vhidhiyo', nav_deck: 'Mapeji', nav_team: 'Chikwata',
      hero_h1: 'Ongororai musati matenda.',
      hero_lead: 'Mwagamuchira masoko eEcoCash kana Econet anokupa kubvunza? Ongororai zvinwiwa nemishonga mumasekhondi mashoma mumitauro yose 16 yeZimbabwe.',
      cta_demo: 'Vhurai Demo →', cta_video: 'Onai Vhidhiyo', cta_deck: 'Mapeji',
      hub_title: 'Ongororai Exornet', about_title: 'Ngei Exornet iripo', who_title: 'Yakagadzirirwa Zimbabwe yese', team_title: 'Yakavakwa nevana',
      welcome_title: 'Mhoroi ku EXORNET', welcome_sub: 'Ongororai masoko anopenyesa nezvigadzirwa nekukasika.',
      welcome_name_lbl: 'Zina renyu (hazvisungiri)', welcome_continue: 'Endererai →', welcome_guest: 'Pindai seMuenzi',
      chooser_title: 'Munoda kuita ngenyi nyamasi?', chooser_sub: 'Sarudzai chimwe pasi apa.',
      choice_scam: 'Ongororai Masoko / Mbavha', choice_scam_desc: 'Isai SMS, link, kana screenshot muone chiyero chengozi.',
      choice_prod: 'Ongororai Chigadzirwa', choice_prod_desc: 'Tumirai barcode, batch code, kana mufananidzo muone chokwadi.',
      video_title: 'Onai Exornet Ichishanda', video_sub: 'Onai mashandiro eExornet mukuchengetedza vanhu.'
    },
    ts: {
      nav_demo: 'Kambela Sweswi', nav_video: 'Vhidiyo', nav_deck: 'Matluka', nav_team: 'Xipano',
      hero_h1: 'Kambela u nga si tshemba.',
      hero_lead: 'U kumile hungu ra EcoCash leri ku kanakanisaka? Kambela swakunwa, mafurha, kumbe mirhi hi ku hatlisa hi tindzimi hinkwato ta 16 ta Zimbabwe.',
      cta_demo: 'Pfula Demo →', cta_video: 'Languta Vhidiyo', cta_deck: 'Matluka',
      hub_title: 'Kambela Exornet', about_title: 'Hikokwalaho ka yini Exornet yi ri kona', who_title: 'Yi endleriwe Zimbabwe hinkwayo', team_title: 'Yi akiwe hi vaaki va mune',
      welcome_title: 'Avuxeni eka EXORNET', welcome_sub: 'Kambela mahungu lama kanakanisaka ni switirhisiwa hi ku hatlisa.',
      welcome_name_lbl: 'Vito ra wena (a swi bohi)', welcome_continue: 'Yana emahlweni →', welcome_guest: 'Nghena tanihi Muendzi',
      chooser_title: 'U lava ku endla yini namuntlha?', chooser_sub: 'Hlawula xin’we laha hansi u sungula.',
      choice_scam: 'Kambela Hungu / Vukanganyisi', choice_scam_desc: 'Chela SMS, link, kumbe xifaniso u vona mpimo wa khombo.',
      choice_prod: 'Kambela Xitirhisiwa', choice_prod_desc: 'Rhumela barcode, batch code, kumbe xifaniso u kambela ntiyiso.',
      video_title: 'Languta Exornet Yi Ri Karhi Yi Tirha', video_sub: 'Xikombiso xa le kusuhi xa ndlela leyi Exornet yi sirhelelaka vanhu ha yona.'
    },
    zsl: {
      nav_demo: '⚡ Try App', nav_video: '▶️ Video', nav_deck: '📊 Slides', nav_team: '👥 Team',
      hero_h1: '🛡️ Check First. Stay Safe.',
      hero_lead: '🤟 Zimbabwean Sign Language (Visual Mode): 📩 Check fake EcoCash SMS. 📦 Check fake drinks, creams & medicine. 🎨 Instant 5-color risk meter.',
      cta_demo: '⚡ Open App →', cta_video: '▶️ Watch Video', cta_deck: '📊 View Slides',
      hub_title: '🧭 Quick Menu', about_title: '🛡️ What Exornet Does', who_title: '🤝 Who Exornet Helps', team_title: '👥 4 Builders',
      welcome_title: '🤟 Welcome to EXORNET', welcome_sub: '📩 Check messages • 📦 Check products • 🎨 Clear color safety meter.',
      welcome_name_lbl: '👤 Name (optional)', welcome_continue: 'Start →', welcome_guest: 'Skip (Guest)',
      chooser_title: '👆 Choose What to Check', chooser_sub: 'Tap 1 card below:',
      choice_scam: '📩 Check Message / Scam', choice_scam_desc: 'Paste SMS or 🖼️ upload screenshot → 🎨 See color risk meter.',
      choice_prod: '📦 Check Drink / Product', choice_prod_desc: 'Type barcode/batch or 📷 upload photo → 🎨 See safety meter.',
      video_title: '▶️ Watch Exornet Video', video_sub: '🎬 Visual walkthrough of scam and product safety checks.'
    },
    st: {
      nav_demo: 'Leka Hona Joale', nav_video: 'Video', nav_deck: 'Maqephe', nav_team: 'Sehlopha',
      hero_h1: 'Hlahloba pele o tshepa.',
      hero_lead: 'Na o fumane molaetsa o belaetsang oa EcoCash kapa Econet? Hlahloba lino, litlolo, le meriana ka metsotsoana ka lipuo tsohle tse 16 tsa Zimbabwe.',
      cta_demo: 'Bula Demo →', cta_video: 'Shebella Video', cta_deck: 'Maqephe',
      hub_title: 'Hlahloba Exornet', about_title: 'Lebaka la Exornet', who_title: 'E etselitsoe Zimbabwe kaofela', team_title: 'E ahiloe ke baahi ba bane',
      welcome_title: 'Kamohelo ho EXORNET', welcome_sub: 'Hlahloba melaetsa e belaetsang le lihlahisoa ka potlako.',
      welcome_name_lbl: 'Lebitso la hao (ha ho hlokehe)', welcome_continue: 'Tsoela pele →', welcome_guest: 'Kena joalo ka Moeti',
      chooser_title: 'U batla ho etsa eng kajeno?', chooser_sub: 'Khetha e ’ngoe ka tlase ho qala.',
      choice_scam: 'Hlahloba Molaetsa / Bomenemene', choice_scam_desc: 'Kenya SMS, link, kapa screenshot u bone tekanyo ea kotsi.',
      choice_prod: 'Hlahloba Sehlahisoa', choice_prod_desc: 'Romela barcode, batch code, kapa setšoantšo ho netefatsa boleng.',
      video_title: 'Shebella Exornet E Sebetsa', video_sub: 'Papiso e khutšoanyane ea kamoo Exornet e sireletsang batho kateng.'
    },
    toi: {
      nav_demo: 'Linga Lino', nav_video: 'Vhidiyo', nav_deck: 'Mapepa', nav_team: 'Kabunga',
      hero_h1: 'Lingula katanasyoma.',
      hero_lead: 'Wakatambula mulumbe wa EcoCash uukukatazya? Lingula zyakunywa, mafuta, na misamu mumasekondi masyoonto mumilaka yoonse 16 ya Zimbabwe.',
      cta_demo: 'Jula Demo →', cta_video: 'Langa Vhidiyo', cta_deck: 'Mapepa',
      hub_title: 'Lingula Exornet', about_title: 'Nkaambo nzi Exornet ncoiko', who_title: 'Yakabambilwa bantu ba Zimbabwe', team_title: 'Yakapangwa abantu bone',
      welcome_title: 'Mwabuka buti ku EXORNET', welcome_sub: 'Lingula milumbe iikatazya azintu zyabuzuba abuzuba.',
      welcome_name_lbl: 'Izina lyako (tacisungilizyi)', welcome_continue: 'Koya kumbele →', welcome_guest: 'Njila mbuli Mweenzu',
      chooser_title: 'Uyanda kucita nzi sunu?', chooser_sub: 'Sala comwe ansi aawa kutalika.',
      choice_scam: 'Lingula Mulumbe / Bubeji', choice_scam_desc: 'Bikka SMS, link, na cifwanikiso ubone cipimo canyoko.',
      choice_prod: 'Lingula Cintu / Cakunywa', choice_prod_desc: 'Tuma barcode, batch code, na cifwanikiso ulingule kasimpe.',
      video_title: 'Langa Exornet Kaibeleka', video_sub: 'Bupanduluzi bufwaafwi bwamabelekele aa Exornet.'
    },
    tn: {
      nav_demo: 'Leka Jaanong', nav_video: 'Bidio', nav_deck: 'Ditsebe', nav_team: 'Setlhopha',
      hero_h1: 'Tlhatlhoba pele o tshepa.',
      hero_lead: 'A o amogetse molaetsa o o belaesang wa EcoCash kgotsa Econet? Tlhatlhoba dino, ditlolo, le melemo ka metsotswana ka dipuo tsotlhe tse 16 tsa Zimbabwe.',
      cta_demo: 'Bula Demo →', cta_video: 'Leba Bidio', cta_deck: 'Ditsebe',
      hub_title: 'Tlhatlhoba Exornet', about_title: 'Lebaka la Exornet', who_title: 'E diretswe Zimbabwe yotlhe', team_title: 'E agilwe ke baagi ba bane',
      welcome_title: 'Amogelesega mo EXORNET', welcome_sub: 'Tlhatlhoba melaetsa e e belaesang le dithoto ka bonako.',
      welcome_name_lbl: 'Leina la gago (ga le patelediwe)', welcome_continue: 'Tswelela →', welcome_guest: 'Tsena jaaka Moeng',
      chooser_title: 'O batla go dira eng gompieno?', chooser_sub: 'Tlhopha se le sengwe fa tlase go simolola.',
      choice_scam: 'Tlhatlhoba Molaetsa / Tsietso', choice_scam_desc: 'Tsenya SMS, link, kgotsa senepe o bone selekanyo sa kotsi.',
      choice_prod: 'Tlhatlhoba Sehlahiswa', choice_prod_desc: 'Romela barcode, batch code, kgotsa senepe go netefatsa boleng.',
      video_title: 'Leba Exornet E Dira', video_sub: 'Pontsho e khutshwane ya ka fa Exornet e sireletsang batho ka teng.'
    },
    ve: {
      nav_demo: 'Lingani Zwino', nav_video: 'Vidio', nav_deck: 'Masiaṱari', nav_team: 'Tshigwada',
      hero_h1: 'Sedzulusani ni sa athu tenda.',
      hero_lead: 'No wana mulaedza wa EcoCash une wa vha timatima? Sedzulusani zwinwiwa, mapfura, na mishonga nga u ṱavhanya nga nyambo dzoṱhe dza 16 dza Zimbabwe.',
      cta_demo: 'Vulani Demo →', cta_video: 'Ṱalelani Vidio', cta_deck: 'Masiaṱari',
      hub_title: 'Sedzulusani Exornet', about_title: 'Ndi ngani Exornet i hone', who_title: 'Yo itelwa Zimbabwe yoṱhe', team_title: 'Yo fhaṱwa nga vhana',
      welcome_title: 'Ni a ṱanganedzwa kha EXORNET', welcome_sub: 'Sedzulusani milaedza i timatimaho na zwibveledzwa nga u ṱavhanya.',
      welcome_name_lbl: 'Dzina lanu (a zwi kombetshedzi)', welcome_continue: 'Bvelani phanḓa →', welcome_guest: 'Dzhenani sa Mueni',
      chooser_title: 'Ni ṱoḓa u ita mini ṋamusi?', chooser_sub: 'Nangani tshithihi afha fhasi u thoma.',
      choice_scam: 'Sedzulusani Mulaedza / Vhufhura', choice_scam_desc: 'Dzhenisani SMS, link, kana tshifanyiso ni vhone muelo wa khombo.',
      choice_prod: 'Sedzulusani Tshibveledzwa', choice_prod_desc: 'Rumelani barcode, batch code, kana tshifanyiso u khwaṱhisedza vhukuma.',
      video_title: 'Ṱalelani Exornet I Tshi Shuma', video_sub: 'Ṱhalutshedzo pfufhi ya nḓila ine Exornet ya tsireledza vhathu ngayo.'
    },
    xh: {
      nav_demo: 'Zama Ngoku', nav_video: 'Ividiyo', nav_deck: 'Amakhasi', nav_team: 'Iqela',
      hero_h1: 'Qinisekisa phambi kokuthemba.',
      hero_lead: 'Ufumene umyalezo okrokrisayo we-EcoCash okanye we-Econet? Hlola iziselo, iikhrim, namayeza ngemizuzwana kuzo zonke iilwimi ezili-16 zaseZimbabwe.',
      cta_demo: 'Vula i-Demo →', cta_video: 'Bukela Ividiyo', cta_deck: 'Amakhasi',
      hub_title: 'Hlola i-Exornet', about_title: 'Kutheni i-Exornet ikhona', who_title: 'Yenzelwe bonke abemi baseZimbabwe', team_title: 'Yakhiwe ngabakhi abane',
      welcome_title: 'Wamkelekile kwi-EXORNET', welcome_sub: 'Hlola imiyalezo ekrokrisayo kunye neemveliso ngokukhawuleza.',
      welcome_name_lbl: 'Igama lakho (alinyanzelekanga)', welcome_continue: 'Qhubeka →', welcome_guest: 'Ngena njengoMwendi',
      chooser_title: 'Ufuna ukwenza ntoni namhlanje?', chooser_sub: 'Khetha enye ngezantsi ukuze uqale.',
      choice_scam: 'Hlola Umyalezo / Ubuqhophololo', choice_scam_desc: 'Faka i-SMS, i-link, okanye i-screenshot ubone umlinganiselo womngcipheko.',
      choice_prod: 'Hlola Imveliso', choice_prod_desc: 'Thumela i-barcode, i-batch code, okanye ifoto uqinisekise ubuqotho.',
      video_title: 'Bukela i-Exornet Isebenza', video_sub: 'Umboniso omfutshane wendlela i-Exornet ekhusela ngayo abantu.'
    }
  };

  function getLang() {
    const saved = localStorage.getItem('exornet-lang') || 'en';
    return DICT[saved] ? saved : 'en';
  }

  function t(key, lang) {
    const code = lang || getLang();
    return (DICT[code] && DICT[code][key]) || EN[key] || '';
  }

  function applyTranslations(code) {
    const lang = DICT[code] ? code : 'en';
    localStorage.setItem('exornet-lang', lang);
    document.documentElement.setAttribute('lang', lang);

    const meta = LANGUAGES.find(l => l.code === lang) || LANGUAGES[0];
    document.querySelectorAll('[data-lang-badge]').forEach(el => {
      el.textContent = meta.short;
    });
    document.querySelectorAll('[data-lang-option]').forEach(btn => {
      btn.classList.toggle('active', btn.dataset.langOption === lang);
    });
    document.querySelectorAll('[data-i18n]').forEach(el => {
      const val = t(el.dataset.i18n, lang);
      if (val) el.textContent = val;
    });

    window.dispatchEvent(new CustomEvent('exornet:langchange', { detail: { code: lang, meta } }));
  }

  function mountPicker() {
    const mount = document.getElementById('langPickerMount');
    if (!mount) return;
    const cur = getLang();
    const curMeta = LANGUAGES.find(l => l.code === cur) || LANGUAGES[0];

    mount.innerHTML = `
      <div class="lang-picker" id="langPicker">
        <button type="button" class="lang-trigger" id="langTriggerBtn" aria-haspopup="listbox" aria-expanded="false" title="Choose any of Zimbabwe's 16 official languages">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
          <span data-lang-badge>${curMeta.short}</span>
          <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><polyline points="6 9 12 15 18 9"/></svg>
        </button>
        <div class="lang-menu" id="langMenu" role="listbox" aria-label="16 Official Languages of Zimbabwe">
          <div class="lang-menu-head">16 Official Languages of Zimbabwe</div>
          <div class="lang-menu-list">
            ${LANGUAGES.map(l => `
              <button type="button" class="lang-opt ${l.code === cur ? 'active' : ''}" data-lang-option="${l.code}" role="option">
                <span class="lang-opt-main">${l.name}</span>
                <span class="lang-opt-sub">${l.native}</span>
              </button>
            `).join('')}
          </div>
        </div>
      </div>
    `;

    const trigger = document.getElementById('langTriggerBtn');
    const menu = document.getElementById('langMenu');

    const close = () => {
      menu.classList.remove('open');
      trigger.setAttribute('aria-expanded', 'false');
    };

    trigger.addEventListener('click', (e) => {
      e.stopPropagation();
      const willOpen = !menu.classList.contains('open');
      menu.classList.toggle('open', willOpen);
      trigger.setAttribute('aria-expanded', String(willOpen));
    });

    menu.querySelectorAll('[data-lang-option]').forEach(btn => {
      btn.addEventListener('click', () => {
        applyTranslations(btn.dataset.langOption);
        close();
      });
    });

    document.addEventListener('click', (e) => {
      if (!mount.contains(e.target)) close();
    });
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') close();
    });
  }

  window.EXORNET_I18N = { LANGUAGES, getLang, t, setLang: applyTranslations };

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => { mountPicker(); applyTranslations(getLang()); });
  } else {
    mountPicker();
    applyTranslations(getLang());
  }
})();

