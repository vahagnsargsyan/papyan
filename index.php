<?php

declare(strict_types=1);
define('COMMUNITY_APP', true);
require_once __DIR__ . '/app/bootstrap.php';

// Replace these placeholders and assets/candidate.jpg before publishing.
$candidateName = 'ԺԱՄԱՆԱԿՆ Է';
$campaignTitle = 'Մեր համայնքը։ Մեր ապագան։';
$flash = take_flash();
$errors = $flash['errors'] ?? [];
$old = $flash['old'] ?? [];
$success = $flash['success'] ?? '';
$formReady = form_configuration_ready();
$recaptchaSiteKey = (string) app_config()['recaptcha']['site_key'];
function old_value(string $key): string { global $old; return e((string) ($old[$key] ?? '')); }
function field_error(string $key): void {
    global $errors;
    if (isset($errors[$key])) {
        echo '<span class="field-error" id="error-' . e($key) . '">' . e($errors[$key]) . '</span>';
    }
}
function invalid_attributes(string $key): string {
    global $errors;
    return isset($errors[$key]) ? ' aria-invalid="true" aria-describedby="error-' . e($key) . '"' : '';
}
?>
<!DOCTYPE html>
<html lang="hy">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Մասնակցեք համայնքի զարգացման ծրագրի ձևավորմանը։ Ներկայացրեք Ձեր բնակավայրի երեք առաջնահերթ հիմնախնդիրները։">
    <meta name="theme-color" content="#102d70">
    <title><?= e($campaignTitle) ?> — <?= e($candidateName) ?></title>
    <link rel="stylesheet" href="assets/styles.css?ih=2333">
    <link rel="icon" href="assets/favicon.svg" type="image/svg+xml">
    <?php if ($formReady): ?>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <?php endif; ?>
</head>
<body>
<a class="skip-link" href="#participate">Անցնել առաջարկների ձևին</a>
<header class="site-header">
    <a class="brand" href="./" aria-label="Գլխավոր էջ">
      <img width="80px" style="max-width: 80px;" src="assets/2.jpg"></a>
    <nav aria-label="Հիմնական նավարկում"><a href="#approach">Մեր մոտեցումը</a><a href="#participate" class="nav-cta">Ձեր առաջարկը <span aria-hidden="true">↗</span></a></nav>
</header>
<main>
  
    <section class="hero" aria-labelledby="hero-title">
        <div class="hero-copy">
            <!--<p class="eyebrow"><span class="red-dash" aria-hidden="true"></span> ԺԱՄԱՆԱԿՆ Է</p>-->
            <h1 id="hero-title">ՎԱՐԴԱՆ ՊԱՊՅԱՆ
            <!--<span class="red-dot">։</span><br>ԺԱՄԱՆԱԿՆ<span class="outlined-word"> Է</span><span class="red-dot">։</span>-->
            </h1>
            <p class="hero-description">Փոփոխությունը սկսվում է լսելուց։ Ձեր մտքերն ու առաջարկները կարող են դառնալ մեր համայնքի զարգացման ծրագրի հիմքը։</p>
            <a class="button button-navy" href="#participate">Ներկայացնել առաջարկ <span aria-hidden="true">↗</span></a>
            <div class="hero-note"><span class="note-line" aria-hidden="true"></span><span>Ձեր ձայնը կարևոր է։<br><strong>Սկսենք Ձեր բնակավայրից։</strong></span></div>
        </div>
        <div class="campaign-poster">
            <div class="poster-red-block" aria-hidden="true"></div><div class="dot-pattern poster-dots" aria-hidden="true"></div>
            <div class="portrait-frame">
              <img src="assets/123.jpg" width="782" height="606" alt="Թեկնածուի լուսանկարի օրինակ՝ տրամադրված պաստառից" fetchpriority="high"></div>
            <span class="poster-crosses" aria-hidden="true">×××</span>
            <!--<div class="vote-banner">ԺԱՄԱՆԱԿՆ Է<div>-->
            <div class="candidate-banner"><?= e($candidateName) ?></div>
            <div class="poster-caption">
             
              <span aria-hidden="true">↗</span></div>
            <span class="poster-square" aria-hidden="true"></span>
        </div>
        <span class="hero-circle" aria-hidden="true"></span>
    </section>
    <div class="statement-strip" aria-label="Մեր սկզբունքները">
      <span>ԺԱՄԱՆԱԿՆ Է</span><i aria-hidden="true">✳</i>
      <span>ԼՍԵԼ</span><i aria-hidden="true">✳</i>
      <span>ՔՆՆԱՐԿԵԼ</span>
      <i aria-hidden="true">✳</i>
      <span>ՄԻԱՍԻՆ ՓՈԽԵԼ</span>
    </div>
     <section class="participation-section">
        <h2>Նոր Հաճն համայնքի հնգամյա զարգացման ծրագրի ռազմավարական վերլուծություն և պլանավորում</h2>

        <p>Համայնքի ուժեղ և թույլ կողմերի, հնարավորությունների և սպառնալիքների համապարփակ վերլուծության իրականացում՝ ռազմավարական որոշումների հիմնավորման և ռիսկերի կառավարման համար։</p>

        <ul>
          <li><strong>Ուժեղ կողմեր՝</strong> ակտիվ երիտասարդություն, հարուստ պատմամշակութային ժառանգություն, արևային էներգետիկ ներուժ և աշխարհագրական բարենպաստ դիրք։</li>
          <li><strong>Թույլ կողմեր՝</strong> մաշված և վնասված ջրամատակարարման և ճանապարհային ենթակառուցվածքներ, վերելակային տնտեսության խնդիրներ և սահմանափակ սեփական եկամուտներ։</li>
          <li><strong>Հնարավորություններ՝</strong> համայնքային բիզնես կառույցների (ՍՊԸ, կոոպերատիվներ) ստեղծում, միջազգային դրամաշնորհների մասնակցություն, զբոսաշրջության զարգացում և թվայնացում։</li>
          <li><strong>Սպառնալիքներ՝</strong> արտագաղթ, տնտեսական տատանումներ, բնակլիմայական և արտակարգ իրավիճակների ռիսկեր։</li>
        </ul>

        <table class="mobile-none">
          <thead>
            <tr>
              <th>Ծրագրի ուղղություն</th>
              <th>Հիմնական նպատակ</th>
              <th>Ակնկալվող արդյունք</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td><strong>Տնտեսություն և Կառավարում</strong></td>
              <td>Սեփական եկամուտների աճ</td>
              <td>Ինքնաբավ և արդյունավետ համայնք</td>
            </tr>
            <tr>
              <td><strong>Ենթակառուցվածքներ</strong></td>
              <td>Կյանքի որակի բարձրացում</td>
              <td>Բարեկարգ ճանապարհներ, ջուր և լույս</td>
            </tr>
            <tr>
              <td><strong>Կրթություն և Երիտասարդություն</strong></td>
              <td>Մարդկային կապիտալի զարգացում</td>
              <td>Տարեկան 100 վերապատրաստված ուսանող, երեխա, ուսուցիչ</td>
            </tr>
            <tr>
              <td><strong>Թվայնացում</strong></td>
              <td>Հասանելի ծառայություններ</td>
              <td>Արագ և թափանցիկ համայնքային ծառայություններ</td>
            </tr>
          </tbody>
        </table>

      <h3>1. Կառավարման արդյունավետություն և տնտեսական նախաձեռնողականություն</h3>
      <ul>
        <li>Անցում «արդյունք ստեղծող» համայնքապետարանի՝ սպառողական մոդելից։</li>
        <li><strong>Գործարար միջավայրի բարելավում․</strong> ներդրումների խթանում, տեղական բիզնեսի աջակցություն և վարչարարության պարզեցում։</li>
        <li><strong>Մարդկային ռեսուրսների կառավարում․</strong> աշխատակազմի մասնագիտական կարողությունների զարգացում, անցում սպասարկման թվայնացման մոդելի։</li>
        <li><strong>Համայնքային գույքի արդյունավետ կառավարում․</strong> համայնքային սեփականություն հանդիսացող գույքի գույքագրում, արդյունավետ տնօրինում։</li>
        <li><strong>Գյուղատնտեսության զարգացման խթանում․</strong> համայնքում գյուղատնտեսական ոլորտի աջակցություն, կոոպերատիվների, միությունների խրախուսում և դրանց հետևանքով՝ արտադրողականության բարձրացում ու ինքնարժեքի նվազեցում։</li>
      </ul>

      <h3>2. Քաղաքաշինություն և ենթակառուցվածքների լայնածավալ բարելավում</h3>
      <ul>
        <li><strong>Արդիական քաղաքաշինություն․</strong> համայնքի համաչափ, պլանավորված զարգացում։ Սահմանափակ կարողություններով մարդկանց համար մատչելի և ներառական միջավայրի ստեղծում։</li>
        <li><strong>Բազմաբնակարան շենքերի արդիականացում․</strong> վերելակային տնտեսության թարմացում և անվտանգության ապահովում։</li>
        <li><strong>Ճանապարհաշինություն․</strong> ասֆալտապատման և սալիկապատման լայնածավալ ծրագրերի իրականացում՝ փողոցներում և բակային տարածքներում։</li>
        <li><strong>Ջրամատակարարում և ջրահեռացում․</strong> ամբողջ համայնքի ջրամատակարարման և ջրահեռացման ցանցերի հիմնանորոգում կամ նոր, արդիական համակարգերի տեղադրում։</li>
        <li><strong>Լուսավորության ցանց․</strong> արտաքին լուսավորության ցանցի ընդլայնում, իսկ քաղաքային համայնքում կոլորիտային լուսամփոփների տեղադրում։</li>
        <li>Պուրակների, խաղահրապարակների, ժամանցի վայրերի կառուցում և բարեկարգում։</li>
        <li>Բնակարանային շինարարության խթանում։</li>
        <li>Գերեզմանատների բարեկարգում, կանաչապատում։</li>
      </ul>

      <h3>3. Բնապահպանություն և կանաչ էներգետիկա</h3>
      <ul>
        <li><strong>Արևային էներգետիկա․</strong> համատեղ արևային էներգետիկ նախագծերի իրականացում համայնքային և բազմաբնակարան շենքերի տանիքներն օգտագործելով, որի արտադրանքը կուղղվի համայնքի և վերելակային տնտեսության ծախսերը կրճատելուն։</li>
        <li>Փողոցների մաքրման նորարար համակարգի և տեխնիկայի ներդրում։</li>
        <li>Շրջակա միջավայրի պահպանություն և էկոլոգիական կրթություն։</li>
      </ul>

      <h3>4. Կրթություն, երիտասարդություն և մասնագիտական զարգացում</h3>
      <ul>
        <li><strong>Նորարար կրթություն․</strong> ժամանակակից, մասնակցային կրթական ծրագրերի ներդրում համայնքային նախադպրոցական և արտադպրոցական կենտրոններում։</li>
        <li><strong>Մասնագիտական կողմնորոշում․</strong> երիտասարդների համար մասնագիտական կողմնորոշման և կարիերայի զարգացման ծրագրերի իրականացում։</li>
        <li><strong>Միջազգային փորձի փոխանակում․</strong> տարեկան 100 ուսանողի, ուսուցչի և երեխաների կրթական փորձի փոխանակման ծրագրեր արտասահմանյան երկրներում։</li>
        <li><strong>Ուսանողական տրանսպորտ․</strong> ուսանողների համար մատչելի կամ անվճար ուսանողական ավտոբուսների ձեռքբերում և շահագործում։</li>
        <li>Նախադպրոցական կրթություն և արտադպրոցական դաստիարակություն։</li>
        <li>Նոր մանկապարտեզների կառուցում։</li>
        <li>Երիտասարդական նախաձեռնությունների խթանում։</li>
        <li>Կրթական, մշակութային և մարզական միջոցառումների ու ծրագրերի աջակցություն։</li>
        <li>Երիտասարդների և բնակիչների գաղափարների ներգրավում համայնքային որոշումների կայացման գործընթացում։</li>
      </ul>

      <h3>5. Թվայնացում և հանրային ծառայություններ</h3>
      <ul>
        <li><strong>Էլեկտրոնային համայնք․</strong> համայնքապետարան-բնակիչ կապի, դիմումների ընդունման և համայնքային ծառայությունների ամբողջական թվայնացում։</li>
      </ul>

      <h3>6. Մշակույթ և զբոսաշրջություն</h3>
      <ul>
        <li><strong>Ժառանգության պահպանում․</strong> պատմամշակութային հուշարձանների հայտնաբերում, վերականգնում և պահպանում։</li>
        <li><strong>Զբոսաշրջության զարգացում․</strong> համայնքում զբոսաշրջային ենթակառուցվածքների ներդրում և խթանող մեխանիզմների ստեղծում։</li>
        <li><strong>Ազգային փոքրամասնությունների մշակույթի խթանում․</strong> համայնքում բնակվող ազգային փոքրամասնությունների մշակութային ժառանգության պահպանում, խթանում և պատշաճ ներկայանալիության ապահովում։</li>
      </ul>

      <h3>7. Սոցիալական ոլորտ, սպորտ և քաղաքացիական հասարակություն</h3>
      <ul>
        <li><strong>Սպորտի զարգացում․</strong> սպորտային ծրագրերի և առողջ ապրելակերպի խթանում։ Բոլոր վարչական տարածքներում ֆուտբոլային և այլ մարզաձևերի ենթակառուցվածքների ստեղծում։</li>
        <li><strong>Սոցիալական աջակցություն․</strong> երիտասարդական և սոցիալապես անապահով խմբերի աջակցության ծրագրերի իրականացում։</li>
        <li><strong>Մասնակցային կառավարում․</strong> քաղաքացիական հասարակության կայացում, որոշումների կայացման գործընթացում բնակիչների ներգրավում։</li>
        <li><strong>Ծնելիության և բազմազավակության խթանում․</strong> համայնքում ժողովրդագրական աճի, ծնելիության և բազմազավակ ընտանիքների աջակցության ծրագրերի իրականացում։</li>
        <li><strong>Բարեգործության խթանում․</strong> բարեգործական նախաձեռնությունների խթանում՝ մշակութային, կրթական, գիտական, առողջապահական, մարզական և սոցիալական հաստատությունների զարգացման նպատակով։</li>
      </ul>

      <h3>8. Անվտանգություն և առողջապահություն</h3>
      <ul>
        <li><strong>Աղետների ռիսկերի կառավարում․</strong> ԱՌԿ՝ արտակարգ իրավիճակների պատրաստվածության գործող պլանների ներդրում և գործնական փորձարկում։</li>
        <li><strong>Առողջապահություն․</strong> տեղական առողջապահական ծառայությունների բարելավում, բուժկետների արդիականացում։</li>
      </ul>
    </section>
        <div class="statement-strip" aria-label="Մեր սկզբունքները">
      <span>ԺԱՄԱՆԱԿՆ Է</span><i aria-hidden="true">✳</i>
      <span>ԼՍԵԼ</span><i aria-hidden="true">✳</i>
      <span>ՔՆՆԱՐԿԵԼ</span>
      <i aria-hidden="true">✳</i>
      <span>ՄԻԱՍԻՆ ՓՈԽԵԼ</span>
    </div>
    <section class="participation-section" id="participate" aria-labelledby="form-title">
        <aside class="participation-intro">
            <p class="eyebrow"><span class="red-dash" aria-hidden="true"></span> ՀԱՄԱՅՆՔԸ ՍԿՍՎՈՒՄ Է ՁԵԶԱՆԻՑ</p>
            <h2 id="form-title">Ի՞նչ փոխենք<br><span class="red-text">միասին։</span></h2>
            <p>Դուք ամենից լավ գիտեք Ձեր բնակավայրի առօրյան։ Պատմեք այն երեք հիմնախնդիրների մասին, որոնց լուծումն առաջնահերթ եք համարում։</p>
            <div class="process-card" id="approach"><span class="small-label">ՁԵՐ ՄԱՍՆԱԿՑՈՒԹՅՈՒՆԸ՝ 3 ՔԱՅԼՈՎ</span><ol><li><span>01</span>Նշեք Ձեր բնակավայրը</li><li><span>02</span>Առանձնացրեք 3 հիմնախնդիր</li><li><span>03</span>Ուղարկեք Ձեր առաջարկը</li></ol></div>
            <div class="privacy-note"><span class="privacy-symbol" aria-hidden="true">↳</span><p>Սա առաջարկների հավաքագրման ձև է, ոչ թե քվեարկություն։ Խնդրում ենք չներառել զգայուն անձնական տվյալներ Ձեր կամ այլ անձանց մասին։</p></div>
            <div class="dot-pattern intro-dots" aria-hidden="true"></div>
        </aside>
        <div class="form-card">
            <div class="form-heading"><span class="small-label">ՁԵՐ ԱՌԱՋԱՐԿԸ</span><span class="required-note"><span>*</span> պարտադիր դաշտեր</span></div>
            <?php if ($success !== ''): ?>
            <div class="notice notice-success" role="status"><strong>Շնորհակալություն մասնակցության համար։</strong><p><?= e($success) ?></p></div>
            <?php endif; ?>
            <?php if ($errors): ?>
            <div class="notice notice-error" role="alert" tabindex="-1"><strong>Խնդրում ենք ստուգել լրացված տվյալները։</strong><ul><?php foreach ($errors as $key => $message): ?><li><?php if ($key !== 'form'): ?><a href="#<?= e($key) ?>"><?= e($message) ?></a><?php else: ?><?= e($message) ?><?php endif; ?></li><?php endforeach; ?></ul></div>
            <?php endif; ?>
            <form method="post" action="submit.php" accept-charset="UTF-8">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <div class="honeypot" aria-hidden="true"><label for="website">Leave this field empty</label><input id="website" name="website" tabindex="-1" autocomplete="off"></div>
                <div class="field"><label for="settlement">Բնակավայր <span class="required-star">*</span></label><input type="text" id="settlement" name="settlement" placeholder="Նշեք քաղաքը կամ գյուղը" maxlength="120" autocomplete="address-level2" value="<?= old_value('settlement') ?>" required<?= invalid_attributes('settlement') ?>><?php field_error('settlement'); ?></div>
                <fieldset class="priorities"><legend>Որո՞նք են համայնքի 3 առաջնահերթ հիմնախնդիրները, որոնք անհրաժեշտ է ներառել համայնքի զարգացման ծրագրում <span class="required-star">*</span></legend><p class="field-hint">Յուրաքանչյուր դաշտում նկարագրեք մեկ հիմնախնդիր։</p>
                <?php for ($i = 1; $i <= 3; $i++): $key = 'priority_' . $i; ?>
                    <div class="priority-field"><label for="<?= $key ?>"><span class="priority-number">0<?= $i ?></span><span>Հիմնախնդիր <?= $i ?><span class="sr-only"> (պարտադիր)</span></span></label><textarea id="<?= $key ?>" name="<?= $key ?>" rows="3" maxlength="1200" placeholder="Ի՞նչ խնդիր եք ցանկանում լուծել…" required<?= invalid_attributes($key) ?>><?= old_value($key) ?></textarea><?php field_error($key); ?></div>
                <?php endfor; ?>
                </fieldset>
                <div class="field"><label for="full_name">Անուն Ազգանուն <span class="required-star">*</span></label><input type="text" id="full_name" name="full_name" placeholder="Ձեր անունը և ազգանունը" maxlength="160" autocomplete="name" value="<?= old_value('full_name') ?>" required<?= invalid_attributes('full_name') ?>><?php field_error('full_name'); ?></div>
                <div class="consent-field"><label class="checkbox-label" for="consent"><input type="checkbox" id="consent" name="consent" value="1" required<?= ($old['consent'] ?? '') === '1' ? ' checked' : '' ?><?= invalid_attributes('consent') ?>><span>Համաձայն եմ, որ իմ անունը, բնակավայրը և առաջարկներն օգտագործվեն համայնքային առաջարկները դիտարկելու նպատակով։ Ծանոթ եմ ստորև նշված reCAPTCHA ստուգման մասին տեղեկությանը։ <span class="required-star">*</span></span></label><?php field_error('consent'); ?></div>
                <div class="recaptcha-field" id="recaptcha" tabindex="-1" role="group" aria-labelledby="recaptcha-label"<?= invalid_attributes('recaptcha') ?>>
                    <p class="recaptcha-label" id="recaptcha-label">Անվտանգության ստուգում <span class="required-star">*</span></p>
                    <p class="recaptcha-disclosure">Սպամից պաշտպանության համար օգտագործվում է Google reCAPTCHA-ն։ Ստուգման բեռնման ընթացքում Google-ը ստանում է զննարկչի և ցանցային տեղեկություններ։ Կիրառվում են Google-ի <a href="https://policies.google.com/privacy" rel="noreferrer">Գաղտնիության քաղաքականությունը</a> և <a href="https://policies.google.com/terms" rel="noreferrer">Օգտագործման պայմանները</a>։</p>
                    <?php if ($formReady): ?>
                    <div class="g-recaptcha" data-sitekey="<?= e($recaptchaSiteKey) ?>" data-size="compact"></div>
                    <p class="field-hint">Լրացրեք ստուգումը և ուղարկեք ձևը։ Եթե այն չի բեռնվում, թարմացրեք էջը կամ փորձեք ավելի ուշ։ Յուրաքանչյուր կրկնակի փորձի համար անհրաժեշտ է նոր ստուգում։</p>
                    <?php else: ?>
                    <div class="notice notice-error" role="status">Առաջարկների ընդունումը դեռ ակտիվացված չէ։ Կայքի պատասխանատուն պետք է ավարտի տվյալների բազայի և reCAPTCHA-ի կարգավորումները։ Խնդրում ենք փորձել ավելի ուշ։</div>
                    <?php endif; ?>
                    <?php field_error('recaptcha'); ?>
                    <noscript><p class="field-error">Ձևն ուղարկելու համար անհրաժեշտ է միացնել JavaScript-ը և անցնել reCAPTCHA ստուգումը։</p></noscript>
                </div>
                <button type="submit" class="button button-red"<?= !$formReady ? ' disabled' : '' ?>>Ուղարկել առաջարկը <span aria-hidden="true">↗</span></button>
                <p class="form-footnote">Միասին ձևավորենք մեր համայնքի օրակարգը։</p>
            </form>
        </div>
    </section>
   
    <section class="closing-banner"><div><span class="small-label">ՄԵՐ ՈՒԺԸ ՄԻԱՍՆՈՒԹՅԱՆ ՄԵՋ Է</span><h2>Լավ համայնքը սկսվում է<br>լսված առաջարկից։</h2></div><a href="#participate" aria-label="Վերադառնալ առաջարկների ձևին">↗</a><div class="dot-pattern closing-dots" aria-hidden="true"></div></section>
</main>
<footer><a class="footer-brand" href="./">ՄԵՐ ՀԱՄԱՅՆՔԸ<span class="red-dot">։</span></a><p></p><a href="#hero-title">Դեպի վեր ↑</a></footer>
</body>
</html>
