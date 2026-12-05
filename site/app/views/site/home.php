<?php $tel = setting('phone_tel'); ?>
<section class="hero">
  <div class="hero-bg" aria-hidden="true"><picture><source type="image/webp" srcset="<?= e(asset('assets/img/hero-stendy.webp')) ?>"><img src="<?= e(asset('assets/img/hero-stendy.jpg')) ?>" alt="" width="1280" height="860" fetchpriority="high"></picture></div>
  <div class="wrap hero-in">
    <div>
      <p class="hero-k">Свой завод в Пскове, больше 20 лет</p>
      <h1>Брусчатка и ЖБИ <span>от производителя</span> без наценки посредников</h1>
      <p class="sub">Тротуарная плитка от <?= number_format($minPave, 0, ',', ' ') ?> ₽/м², кольца колодезные, плиты, люки и бордюры с завода на Карбышева, 26а. Посчитаем за 15 минут и привезём манипулятором.</p>
      <div class="cta">
        <a class="btn btn-brand" href="<?= e(url('raschet/')) ?>">Рассчитать стоимость</a>
        <a class="btn btn-ghost" href="tel:<?= e($tel) ?>" data-goal="phone">Позвонить</a>
      </div>
      <div class="hero-cert">
        <div class="hero-cert-p"><button type="button" data-cert="0" aria-label="Сертификат на брусчатку"><picture><source type="image/webp" srcset="<?= e(asset('assets/img/sert-bruschatka-mini.webp')) ?>"><img src="<?= e(asset('assets/img/sert-bruschatka-mini.jpg')) ?>" alt="" width="180" height="255"></picture></button><button type="button" data-cert="1" aria-label="Сертификат на бордюры"><picture><source type="image/webp" srcset="<?= e(asset('assets/img/sert-bordyury-mini.webp')) ?>"><img src="<?= e(asset('assets/img/sert-bordyury-mini.jpg')) ?>" alt="" width="180" height="255"></picture></button></div>
        <div><b>Продукция сертифицирована</b><span>Брусчатка по ГОСТ 17608-2017, бордюры по ГОСТ 32961-2014. Сертификаты действуют до 2030 года.</span><button type="button" class="hero-cert-l" data-cert="0">Посмотреть сертификаты</button></div>
      </div>
    </div>
    <div class="price-card">
      <div class="body">
        <h3>Цены завода</h3><small class="muted"><?= e(price_date_text()) ?></small>
        <?php foreach ($forms as $f): ?><a class="row" href="<?= e(url($f['url'])) ?>"><i><?= picture(jdec($f['images'])[0] ?? '', '', '48px') ?></i><span>«<?= e($f['name']) ?>»</span><b>от <?= number_format($f['min_price'], 0, ',', ' ') ?> ₽/м²</b></a><?php endforeach; ?>
        <?php foreach (array_slice($popular, 0, 2) as $p): ?><a class="row" href="<?= e(url($p['url'])) ?>"><i><?= picture($p['images_a'][0] ?? '', '', '48px') ?></i><span><?= e(str_replace('-', '‑', $p['name'])) ?></span><b><?= $p['price'] ? number_format((int)$p['price'], 0, ',', ' ') . ' ₽' : 'по запросу' ?></b></a><?php endforeach; ?>
        <button class="btn btn-line btn-wide" type="button" data-lead="callback" data-title="Расчёт на мой участок">Получить расчёт на мой участок</button>
      </div>
    </div>
  </div>
</section>

<section class="prod-strip">
  <div class="wrap">
    <div class="ps-g">
      <?php
        $byS = array_column($cats, null, 'slug');
        $pz = [['bruschatka/', 'Брусчатка', jdec($forms[0]['images'])[0] ?? '', 'от ' . number_format($minPave, 0, ',', ' ') . ' ₽/м²', '4 формы, 50+ видов']];
        foreach ([['bordyury', 'Бордюры', 'бортовой камень'], ['kolca', 'Кольца колодезные', 'для колодцев и септиков']] as [$sl, $nm, $sub]) if (isset($byS[$sl])) $pz[] = [$byS[$sl]['url'], $nm, $byS[$sl]['img'], 'от ' . number_format($byS[$sl]['min_price'], 0, ',', ' ') . ' ₽', $sub];
        $zmin = min(array_filter(array_column(array_filter($cats, fn($c) => !in_array($c['slug'], ['bordyury', 'kolca'], true)), 'min_price'))); $pz[] = ['zhbi/', 'ЖБИ', ($byS['fbs']['img'] ?? ''), 'от ' . number_format($zmin, 0, ',', ' ') . ' ₽', 'плиты, люки, ФБС'];
        if ($lawn) $pz[] = ['gazonnaya-reshetka/', 'Газонная решётка', $lawn['img'], 'от ' . number_format($lawn['min_price'], 0, ',', ' ') . ' ₽', 'парковка на газоне'];
        foreach ($pz as [$u, $nm, $img, $pr, $sub]): ?>
        <a class="ps" href="<?= e(url($u)) ?>"><i><?= $img ? picture($img, $nm, '96px') : '<img src="' . e(asset('assets/img/gazon-ill.jpg')) . '" alt="">' ?></i><span><b><?= e($nm) ?></b><small><?= e($sub) ?></small><em><?= e($pr) ?></em></span></a>
      <?php endforeach; ?>
    </div>
  </div>
</section>


<section class="sec" id="katalog">
  <div class="wrap">
    <div class="sec-head">
      <div><h2>Подберите плитку для двора, дорожек и парковки</h2>
        <p class="lead">Цена за м² без скрытых доплат. Бетон В25, морозостойкость F₂200: не крошится после зимы.</p></div>
      <a class="btn btn-line" href="<?= e(url('bruschatka/')) ?>">Все формы и цвета</a>
    </div>
    <div class="cards4">
      <?php foreach ($forms as $f): $img = jdec($f['images'])[0] ?? ''; ?>
        <a class="card-p card-pave" href="<?= e(url($f['url'])) ?>">
          <div class="pic"><?= picture($img, 'Брусчатка ' . $f['name'], '(max-width: 700px) 50vw, 300px') ?></div>
          <div class="body"><h3>«<?= e($f['name']) ?>»</h3><p class="meta"><?= $f['colors_n'] ?> <?= plural($f['colors_n'], 'цвет', 'цвета', 'цветов') ?> · <?= e(implode(', ', array_map(fn($x) => $x[0] . '×' . $x[1], jdec($f['elements'])))) ?> мм</p>
            <div class="foot"><span class="price"><small>от</small> <?= number_format($f['min_price'], 0, ',', ' ') ?> ₽<small>/м²</small></span><span class="go">Подобрать цвет →</span></div></div>
        </a>
      <?php endforeach; ?>
    </div>
    <?php if ($lawn): ?>
      <a class="strip-link" href="<?= e(url('gazonnaya-reshetka/')) ?>"><b>Новинка: газонная решётка</b><span>Парковка на газоне без луж и колеи<?= $lawn['min_price'] ? ', ' . number_format($lawn['min_price'], 0, ',', ' ') . ' ₽/' . e((string)val('SELECT price_unit FROM products WHERE category_id = ? AND visible = 1 ORDER BY sort LIMIT 1', [$lawn['id']])) : '' ?> →</span></a>
    <?php endif; ?>
  </div>
</section>

<section class="sec try3d-sec">
  <div class="wrap">
    <div class="try3d">
      <a class="try3d-pic" href="<?= e(url('3d/')) ?>" aria-label="Открыть 3D-примерочную"><img src="<?= e(asset('assets/img/tryon-promo.webp')) ?>" alt="Двор с плиткой в 3D-примерочной" width="960" height="600" loading="lazy"></a>
      <div class="try3d-t"><b>Посмотрите плитку у своего дома до покупки</b>
        <ul class="ticks"><li><b>В 3D:</b> свой дом, крыша, забор, нарисуйте дорожки и площадки</li><li><b>На фото своего двора:</b> загрузите снимок, и плитка ляжет в перспективе</li><li>Смета сразу, проект можно отправить менеджеру</li></ul>
        <div class="cta-row"><a class="btn btn-white" href="<?= e(url('3d/')) ?>" data-goal="tryon_open">Открыть 3D</a><a class="btn btn-ghost-w" href="<?= e(url('3d/?photo=1')) ?>" data-goal="tryon_photo">Примерить на фото</a></div>
      </div>
    </div>
  </div>
</section>

<section class="sec calc-sec" id="raschet">
  <div class="wrap">
    <?= render('site/_calc', ['calc' => calc_data(), 'compact' => true]) ?>
  </div>
</section>

<section class="sec" id="zhbi">
  <div class="wrap">
    <div class="sec-head">
      <div><h2>Кольца, плиты, люки, бордюры и ФБС</h2>
        <p class="lead">Для колодцев, септиков, фундаментов и дорог. Доставим и опустим кольца манипулятором.</p></div>
      <a class="btn btn-line" href="<?= e(url('zhbi/')) ?>">Весь каталог ЖБИ</a>
    </div>
    <div class="cats">
      <?php foreach ($cats as $c): ?>
        <a class="cat" href="<?= e(url($c['url'])) ?>"><div class="pic"><?= picture($c['img'], $c['name'], '(max-width: 700px) 50vw, 200px') ?></div><b><?= e($c['name']) ?></b><span><?= $c['min_price'] ? 'от ' . number_format($c['min_price'], 0, ',', ' ') . ' ₽' : 'цена по запросу' ?></span></a>
      <?php endforeach; ?>
    </div>
    <h3 class="h3">Популярное</h3>
    <div class="ptable">
      <?php foreach ($popular as $p): ?>
        <div class="prow">
          <a class="pname" href="<?= e(url($p['url'])) ?>"><?= e($p['name']) ?></a>
          <span class="pspec"><?= e(spec_line($p)) ?></span>
          <?= price_html($p['price'] ? (int)$p['price'] : null, $p['price_unit']) ?>
          <button class="btn btn-line btn-sm" type="button" data-lead="product" data-product="<?= e($p['name']) ?>" data-qty="1">Заявка</button>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="sec why-sec">
  <div class="wrap why">
    <div class="why-pic"><picture><source type="image/webp" srcset="<?= e(url('assets/img/foto-7.webp')) ?>"><img src="<?= e(url('assets/img/foto-7.jpg')) ?>" alt="Производство Монолит-Вест" width="800" height="524" loading="lazy"></picture>
      <div class="cert" data-cert="0" role="button" tabindex="0"><b>Сертифицированная продукция</b><small>Один из двух сертифицированных производителей в области</small></div></div>
    <div>
      <h2>Покупаете у завода, а не у перекупщика</h2>
      <div class="feat">
        <div><b>Плитка не крошится после зимы</b><p>Бетон класса В25, морозостойкость F₂200, водопоглощение не более 6%, ГОСТ 17608-2017.</p></div>
        <div><b>Цена завода</b><p>Своё производство в Пскове, без наценки магазинов и посредников.</p></div>
        <div><b>Привезём и выгрузим</b><p>Свои краны-манипуляторы: выгрузим куда скажете, опустим кольца, уложим плиты.</p></div>
        <div><b>Выбор вживую</b><p>На площадке уложены образцы всех цветов: цвет на экране всегда немного отличается.</p></div>
      </div>
    </div>
  </div>
</section>

<section class="stats">
  <div class="wrap stats-in">
    <div class="stat"><b data-count="20">20+</b><span>лет производим брусчатку и ЖБИ</span></div>
    <div class="stat"><b>1 из 2</b><span>сертифицированных производителей в области</span></div>
    <div class="stat"><b>50+</b><span>видов плитки: <?= count($forms) ?> формы, одноцветные и колормикс</span></div>
    <div class="stat"><b>15 минут</b><span>и у вас расчёт с доставкой</span></div>
  </div>
</section>

<section class="sec">
  <div class="wrap">
    <h2>От заявки до плитки во дворе</h2>
    <ol class="steps">
      <li><b>Заявка или звонок</b><p>Оставьте телефон или площадь. Можно прислать план участка.</p></li>
      <li><b>Расчёт за 15 минут</b><p>Пришлём цену с запасом на подрезку, бордюрами и доставкой.</p></li>
      <li><b>Выбор цвета</b><p>По фото, в 3D-примерочной или вживую на площадке.</p></li>
      <li><b>Доставка</b><p>Привозим на объект в удобный день и выгружаем манипулятором.</p></li>
    </ol>
  </div>
</section>

<section class="sec works-sec">
  <div class="wrap">
    <h2>Наши работы</h2>
    <p class="lead">Дорожки и площадки из нашей плитки у клиентов в Пскове и области.</p>
    <div class="gal works">
      <?php foreach ([['rabota-1', 'Площадка под навесом, «Новый город» серый с красным'], ['rabota-2', 'Отмостка вдоль дома, «Новый город» чёрный'], ['rabota-3', 'Серый с красным, вид у забора'], ['rabota-4', 'Дорожка с бордюром, «Новый город» чёрный'], ['rabota-5', 'Площадка во дворе, серый с красным']] as [$f, $alt]): ?>
        <figure><picture><source type="image/webp" srcset="<?= e(asset("assets/img/$f.webp")) ?>"><img src="<?= e(asset("assets/img/$f.jpg")) ?>" alt="<?= e($alt) ?>" loading="lazy"></picture></figure>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="sec yard">
  <div class="wrap">
    <h2>Приезжайте и выберите цвет вживую</h2>
    <p class="lead">На площадке у завода уложены все цвета и формы. На экране оттенок выглядит иначе, а здесь видно, как плитка ляжет у вас во дворе.</p>
    <div class="gal">
      <?php foreach ([['foto-2', 'Стенды с образцами'], ['foto-4', 'Ёлочка, колормикс'], ['foto-6', 'Въезд во двор'], ['foto-3', 'Все цвета рядом'], ['foto-5', 'Серый «Старый город»']] as [$f, $cap]): ?>
        <figure><picture><source type="image/webp" srcset="<?= e(url("assets/img/$f.webp")) ?>"><img src="<?= e(url("assets/img/$f.jpg")) ?>" alt="<?= e($cap) ?>" width="800" height="524" loading="lazy"></picture><figcaption><?= e($cap) ?></figcaption></figure>
      <?php endforeach; ?>
    </div>
    <div class="visit"><div><b><?= e(setting('address')) ?></b><p><?= e(setting('hours')) ?>. Покажем образцы и посчитаем на месте.</p></div>
      <a class="btn btn-brand" href="<?= e(url('kontakty/')) ?>">Как добраться</a></div>
  </div>
</section>

<?= render('site/_faq', ['faq' => $faq]) ?>
<?= render('site/_cta', []) ?>

<dialog class="modal cert-modal" id="cert" aria-label="Сертификаты соответствия">
  <button type="button" class="modal-x" data-cert-close aria-label="Закрыть">×</button>
  <div class="cert-tabs"><button type="button" data-cert-go="0">Брусчатка · ГОСТ 17608-2017</button><button type="button" data-cert-go="1">Бордюры · ГОСТ 32961-2014</button></div>
  <a class="cert-big" data-cert-big target="_blank" rel="noopener"><img alt="" width="1100" height="1557"></a>
  <p class="cert-note">Сертификаты соответствия, действуют до 2030 года. Нажмите на документ, чтобы открыть его крупно.</p>
</dialog>
<script>window.MW_CERTS=[{src:<?= json_encode(asset('assets/img/sert-bruschatka.jpg')) ?>,alt:"Сертификат соответствия на тротуарные плиты, ГОСТ 17608-2017"},{src:<?= json_encode(asset('assets/img/sert-bordyury.jpg')) ?>,alt:"Сертификат соответствия на бортовые камни, ГОСТ 32961-2014"}];</script>
