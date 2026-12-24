<?php
/**
 * Home.
 *
 * @package Filo
 */

get_header();
?>
<style>
#top{overflow-x:clip}.hl{flex:1 1 300px;min-width:0;margin:0;display:flex;flex-direction:column;align-items:center;justify-content:center;align-self:stretch;min-height:clamp(320px,38vw,520px)}.hl-lamp{position:relative;width:clamp(76px,8.4vw,118px);transform-origin:50% 0;color:var(--ink)}.hl-lamp svg{position:relative;display:block;width:100%;height:auto;overflow:visible}.hl-halo{position:absolute;left:50%;top:76%;width:420%;aspect-ratio:1;transform:translate(-50%,-50%);border-radius:50%;background:radial-gradient(circle,rgba(217,67,43,.30),rgba(217,67,43,.10) 38%,rgba(217,67,43,0) 68%);pointer-events:none}.hl-cap{margin-top:clamp(36px,5vw,64px);font-style:italic;font-size:17px;color:#3A3732;text-align:center}@media (max-width:760px){#top{gap:0!important}.hero-txt{display:contents}.hero-txt>*{flex:0 0 100%}.hero-txt>p.m{order:1}.hero-txt>h1{order:2}.hero-txt>p:not(.m){order:3}.hero-txt>div{order:4}.hl{order:5;flex-basis:100%;min-height:0;margin:56px 0 0}.hl-lamp{width:58px}.hl-cap{margin-top:26px;font-size:16px}}#top.fl-on .hl-lamp,#top.fl-on .hl-halo,#top.fl-on .hl-cap{opacity:0}#top.fl-on .hl .glass{opacity:.25}.is-dark .hl-cap,.pg.dark .hl-cap{color:#A8A397}
.fl-svg{position:absolute;left:0;top:0;z-index:0;overflow:visible;pointer-events:none;max-width:none!important;max-height:none!important}.fl-path{fill:none;stroke:var(--accent);stroke-width:1.6;stroke-linecap:round}.fl-dot{fill:var(--accent);transform-box:fill-box;transform-origin:center;opacity:0}.fl-on>*:not(.fl-svg){position:relative;z-index:1}.cw{position:relative}.cw>li{position:relative;z-index:1}.fl-on .fl-in-hero,.fl-on .fl-in-come,.fl-on .fl-in-ap,.fl-on .ap-card,.fl-on .fl-quote{opacity:0}#scrivimi.fl-on>div{opacity:0}#scrivimi.fl-on>div label,#scrivimi.fl-on>div button{opacity:0}@media (prefers-reduced-motion:reduce){.fl-on *{opacity:1!important}}

.pr-svg{position:absolute;left:0;top:0;z-index:0;overflow:visible;pointer-events:none}.pr-path{fill:none;stroke:var(--accent);stroke-width:1.6;stroke-linecap:round}#perche .pi-grid{position:relative;z-index:1}.pr-knot{position:absolute;z-index:2;width:9px;height:9px;border-radius:50%;background:var(--accent);transform:scale(0)}.pr-anim .pr-in,.pr-anim .pr-fig,.pr-anim .pr-list>li,.pr-anim .pr-end{opacity:0}@media (prefers-reduced-motion:reduce){.pr-knot{transform:none}}

.pc-u{background:linear-gradient(var(--accent),var(--accent)) 0 100%/100% 3px no-repeat;-webkit-box-decoration-break:clone;box-decoration-break:clone;padding-bottom:2px}.pc-knot-c{transform-box:fill-box;transform-origin:center}.pc-anim .pc-knot-c{transform:scale(0)}.pc-anim .pc-line{opacity:0}.pc-anim .pc-u{background-size:0% 3px}

.ap-grid{display:grid;grid-template-columns:minmax(0,4fr) minmax(0,4fr) minmax(0,4fr);gap:clamp(20px,3vw,32px);align-items:stretch}.ap-grid>div:first-child{align-self:start}.ap-img{aspect-ratio:6/5}.ap-card{transition:transform .2s}.ap-card:hover{transform:translateY(-3px)}@media (max-width:900px){.ap-grid{grid-template-columns:1fr 1fr}.ap-grid>div:first-child{grid-column:1/-1}}@media (max-width:560px){.ap-grid{grid-template-columns:1fr}.ap-img{aspect-ratio:16/9}}@media (prefers-reduced-motion:reduce){.ap-card{transition:none}}

.pi-grid{display:grid;grid-template-columns:minmax(0,5fr) minmax(0,7fr);gap:clamp(32px,6vw,80px);align-items:center}.pi-grid figure{max-width:440px}@media (max-width:800px){.pi-grid{grid-template-columns:1fr}.pi-grid figure{max-width:360px;margin:0 auto}}

.cw{list-style:none;margin:0;padding:0;display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:24px}
.cw-hint{display:none}
@media (max-width:900px){.cw{display:flex;overflow-x:auto;scroll-snap-type:x mandatory;gap:16px;margin:0 calc(-1 * clamp(16px, 4vw, 40px));padding:0 clamp(16px, 4vw, 40px) 8px;scroll-padding:0 clamp(16px, 4vw, 40px);scrollbar-width:none}.cw::-webkit-scrollbar{display:none}.cw>li{flex:0 0 min(76vw, 320px);scroll-snap-align:start}.cw-hint{display:inline}}
.pc-dis{display:block;width:clamp(150px,18vw,210px);height:auto;margin:0 auto 22px;overflow:visible}.pc-dis path,.pc-dis rect{fill:none;stroke:var(--accent);stroke-width:1.6;stroke-linecap:round;stroke-linejoin:round;stroke-dasharray:1;stroke-dashoffset:0}.pc-dis .pc-luce{fill:var(--accent);stroke:none;opacity:.22}.pc-dis.wait path,.pc-dis.wait rect{stroke-dashoffset:1}.pc-dis.wait .pc-luce{opacity:0}.pc-dis.wait.on path,.pc-dis.wait.on rect{stroke-dashoffset:0;transition:stroke-dashoffset 1.1s cubic-bezier(.4,0,.2,1) calc(var(--d,0s) - var(--o,0s))}.pc-dis.wait.on .pc-luce{opacity:.22;transition:opacity .9s ease calc(4.4s - var(--o,0s))}.pc-dis-casa.solo{--o:2.4s}
</style>
<section id="top" style="display: flex; flex-wrap: wrap; gap: 40px; padding: clamp(40px, 7vw, 88px) 0 clamp(48px, 8vw, 96px); align-items: center">
<div class="hero-txt" style="flex: 1 1 380px; min-width: 0">
<p class="m fl-in-hero" style="margin: 0 0 28px; color: var(--mute)">La bottega</p>
<h1 class="h fl-in-hero" style="margin: 0; font-size: clamp(46px, 6.6vw, 100px); line-height: .9; font-weight: 600; letter-spacing: -.045em">Chi ti cerca,<br>ti trova.<br><span style="display: block; margin-top: .22em; font-family: 'Literata', Georgia, serif; font-style: italic; font-weight: 400; font-size: .5em; line-height: 1.1; letter-spacing: -.01em">Con le parole giuste.</span></h1>
<p class="fl-in-hero" style="margin: 40px 0 0; max-width: 34em; font-size: clamp(19px, 1.7vw, 22px); line-height: 1.5">Filo è una piccola bottega che costruisce siti per professionisti e non solo, ne scrive i testi e li accende dove la gente cerca davvero.</p>
<div class="fl-in-hero" style="display: flex; flex-wrap: wrap; gap: 12px; margin-top: 36px">
<a href="<?php echo esc_url( filo_url( 'insegna-accesa' ) ); ?>" class="btn fill m">Accendi l’insegna</a>
<a href="#scrivimi" class="btn m">Scrivi alla bottega</a>
</div>
</div>
<figure class="hl" aria-label="Una lampadina appesa a un filo, accesa">
<div class="hl-lamp"><span class="hl-halo" aria-hidden="true"></span><svg viewBox="0 0 24 74" aria-hidden="true"><path class="glass" d="M12 0 C 20 0 24 7 24 15 C 24 23 19 28 17.5 33 L 17.5 38 L 6.5 38 L 6.5 33 C 5 28 0 23 0 15 C 0 7 4 0 12 0 Z" fill="var(--accent)" transform="translate(0 74) scale(1 -1)"></path><rect x="6.5" y="0" width="11" height="34.5" fill="currentColor"></rect><rect x="6.5" y="22" width="11" height="1.6" fill="var(--paper)"></rect><rect x="6.5" y="27" width="11" height="1.6" fill="var(--paper)"></rect></svg></div>
<figcaption class="hl-cap">Fi·lo, s.m. – quello che tiene accesa la lampadina.</figcaption>
</figure>
</section>

<section id="piazza" style="border-top: 1px solid var(--ink); padding: 64px 0 88px">
<p class="m" style="margin: 0 0 48px; color: var(--mute); text-align: center">La piazza e la casa</p>
<div class="pc-top" style="position: relative; max-width: 980px; margin: 0 auto">
<svg class="thread-h" data-pc-thread viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true" style="position: absolute; inset: 0; width: 100%; height: 100%; overflow: visible; pointer-events: none">
<path d="M25 65 C 27 80, 64 84, 75 76 C 82 92, 54 88, 50 100" fill="none" stroke="var(--accent)" stroke-width="2" stroke-linecap="round" vector-effect="non-scaling-stroke"></path>
</svg>
<svg class="thread-v" data-pc-thread viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true" style="position: absolute; inset: 0; width: 100%; height: 100%; overflow: visible; pointer-events: none">
<path d="M50 35 C 28 39, 72 43, 50 47.5 M50 90 C 40 94, 60 97, 50 100" fill="none" stroke="var(--accent)" stroke-width="2" stroke-linecap="round" vector-effect="non-scaling-stroke"></path>
</svg>
<div class="pc-cols" style="position: relative; display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 40px 96px; padding-bottom: 150px; text-align: center">
<div>
<svg class="pc-dis" viewBox="0 0 230 192" aria-hidden="true"><path pathLength="1" style="--d:0s" d="M0 184 H230"/><path pathLength="1" style="--d:.2s" d="M58 184 C60 176 62 172 66 170 V64"/><path pathLength="1" style="--d:.2s" d="M74 184 C72 176 70 172 66 170"/><path pathLength="1" style="--d:.6s" d="M60 64 H72 M56 40 L58 64 M76 40 L74 64 M52 40 H80 L66 26 Z M66 26 V18 M66 14 a3 3 0 1 0 0.1 0"/><path pathLength="1" style="--d:.9s" d="M62 46 V58 M70 46 V58"/><path pathLength="1" style="--d:1.1s" d="M104 150 H214 M106 150 C102 150 100 156 102 162 M212 150 C216 150 218 156 216 162 M112 150 V184 M206 150 V184 M100 162 H112 M206 162 H218"/><path pathLength="1" style="--d:1.4s" d="M110 136 H208 M110 124 H208 M110 112 H208 M114 108 V150 M204 108 V150"/><path pathLength="1" style="--d:1.8s" d="M168 106 C170 98 182 96 186 102 L194 98 L190 106 C188 110 176 112 168 106 Z M178 108 V112 M182 108 V112 M174 101 h0.1"/><path pathLength="1" style="--d:2.1s" d="M18 184 l6 -6 M96 184 l6 -6 M150 184 l6 -6"/></svg>
<h2 class="h" style="margin: 0 0 14px; font-size: clamp(30px, 3.6vw, 46px); line-height: 1; font-weight: 600">La piazza</h2>
<p style="margin: 0 auto; max-width: 19em; font-size: 19px; line-height: 1.55">I social sono la piazza: ci si incontra, ci si mostra, si guarda chi passa. È bello starci, ma non è casa tua.</p>
</div>
<div>
<svg class="pc-dis pc-dis-casa" viewBox="0 0 230 192" aria-hidden="true"><path pathLength="1" style="--d:2.4s" d="M0 184 H230"/><path pathLength="1" style="--d:2.5s" d="M40 184 V40 H190 V184 M34 40 H196 M36 32 H194"/><path pathLength="1" style="--d:2.8s" d="M96 184 V128 C96 104 134 104 134 128 V184 M115 113 V184 M110 150 h0.1 M120 150 h0.1 M90 190 H140"/><rect pathLength="1" style="--d:3s" x="146" y="132" width="20" height="13" rx="2"/><path pathLength="1" style="--d:3.1s" d="M152 136 L154.5 134.5 V142.5 M157.5 136.5 C157.5 133.8 162.5 133.8 162.5 136.5 C162.5 138.6 157.5 140.4 157.5 142.5 H162.5"/><rect class="pc-luce" x="60" y="58" width="26" height="36"/><path pathLength="1" style="--d:3.2s" d="M60 58 H86 V94 H60 Z M73 58 V94 M60 76 H86 M56 94 H90"/><path pathLength="1" style="--d:3.4s" d="M144 58 H170 V94 H144 Z M157 58 V94 M138 94 H176 M140 94 V108 M174 94 V108 M138 108 H176 M148 94 V108 M157 94 V108 M166 94 V108"/><path pathLength="1" style="--d:3.7s" d="M180 108 V96 M180 100 C186 98 188 92 186 88 M180 104 C174 102 172 96 174 92"/><path pathLength="1" style="--d:4.3s" d="M52 64 l-6 -4 M52 76 h-8 M52 88 l-6 4"/></svg>
<h2 class="h" style="margin: 0 0 14px; font-size: clamp(30px, 3.6vw, 46px); line-height: 1; font-weight: 600">La casa</h2>
<p style="margin: 0 auto; max-width: 19em; font-size: 19px; line-height: 1.55">Chi ti vuole trovare davvero ha bisogno di un indirizzo. Uno spazio tuo, per raccontare la tua storia con calma, che resta tuo anche quando la piazza cambia.</p>
</div>
</div>
</div>
<div style="display: flex; flex-direction: column; align-items: center; text-align: center">
<svg class="pc-knot" viewBox="0 0 40 64" width="60" height="96" aria-hidden="true" style="display: block; overflow: visible"><path class="pc-knot-p" d="M20 0 L20 14 C 5 13, 4 33, 19 31 C 34 29, 34 12, 21 17 C 11 21, 13 36, 20 41 L20 64" fill="none" stroke="var(--accent)" stroke-width="2" vector-effect="non-scaling-stroke" stroke-linecap="round" stroke-linejoin="round"></path><circle class="pc-knot-c" cx="20" cy="24" r="4.2" fill="var(--accent)"></circle></svg>
<p class="h pc-line" style="margin: 14px auto 0; max-width: 16em; padding: 0 12px; box-sizing: border-box; overflow-wrap: break-word; font-size: clamp(22px, 5.4vw, 42px); line-height: 1.15; font-weight: 600; letter-spacing: -.025em">La bottega costruisce la tua casa, e <span class="pc-u">ci accende l’insegna</span>.</p>
</div>
</section>

<section id="perche" style="border-top: 1px solid var(--ink); padding: 64px 0 80px; position: relative">
<svg class="pr-svg" aria-hidden="true"><path class="pr-path" d=""/></svg>
<div class="pi-grid">
<figure class="pr-fig" style="margin: 0; background: var(--frame); padding: 12px 12px 0; transform: rotate(1.2deg); box-shadow: 0 1px 2px rgba(0,0,0,.08), 0 10px 30px rgba(0,0,0,.09)">
<?php $filo_pi = get_posts( array( 'post_type' => 'attachment', 'name' => 'chi-ascolto', 'posts_per_page' => 1 ) ); $filo_pi_src = $filo_pi ? wp_get_attachment_image_url( $filo_pi[0]->ID, 'large' ) : get_template_directory_uri() . '/assets/img/chi-ascolto.jpg'; ?>
<div style="aspect-ratio: 4 / 5; overflow: hidden; background: #1b1916"><img src="<?php echo esc_url( $filo_pi_src ); ?>" alt="Un uomo e una donna seduti a un tavolino di un caffè, lei parla e lui prende appunti su un quaderno" width="928" height="1152" loading="lazy" style="display: block; width: 100%; height: 118%; object-fit: cover; object-position: center top"></div>
<figcaption style="font-style: italic; font-size: 16px; color: #3A3732; padding: 14px 4px 18px">Il quaderno, il caffè, la prima pagina.</figcaption>
</figure>
<div>
<p class="m pr-in" style="margin: 0 0 14px; color: var(--mute)">Perché la bottega</p>
<h2 class="h pr-in" style="margin: 0; font-size: clamp(36px, 5vw, 60px); font-weight: 600; line-height: 1.02; letter-spacing: -.035em">Si comincia da un racconto.</h2>
<ul class="pr-list" style="list-style: none; margin: 36px 0 0; padding: 0">
<li style="padding: 16px 0; border-top: 1px solid var(--line)"><span class="h" style="font-weight: 600; font-size: 21px">Il sito, scritto bene.</span> <span style="font-size: 18px; line-height: 1.5">Poche pagine, le parole giuste, le tue foto vere.</span></li>
<li style="padding: 16px 0; border-top: 1px solid var(--line)"><span class="h" style="font-weight: 600; font-size: 21px">La scheda Google, in ordine.</span> <span style="font-size: 18px; line-height: 1.5">Orari, foto e recensioni, sulla mappa e nelle risposte delle intelligenze artificiali.</span></li>
<li style="padding: 16px 0; border-top: 1px solid var(--line); border-bottom: 1px solid var(--line)"><span class="h" style="font-weight: 600; font-size: 21px">La luce sempre accesa.</span> <span style="font-size: 18px; line-height: 1.5">Una persona che risponde, anche su WhatsApp, e tiene tutto aggiornato.</span></li>
</ul>
<p class="pr-end" style="margin: 28px 0 0; font-style: italic; font-size: 20px">Gli attrezzi ce li hanno tutti. La mano no.</p>
<a href="<?php echo esc_url( filo_url( 'insegna-accesa' ) ); ?>" class="btn m pr-end" style="margin-top: 28px">Scopri Insegna accesa</a>
</div>
</div>
</section>


<?php $filo_img = function ( $slug ) { global $wpdb; $a = get_posts( array( 'post_type' => 'attachment', 'name' => $slug, 'posts_per_page' => 1 ) ); $id = $a ? $a[0]->ID : (int) $wpdb->get_var( $wpdb->prepare( "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'attachment' AND post_name LIKE %s ORDER BY ID ASC LIMIT 1", $wpdb->esc_like( $slug ) . '-%' ) ); return $id ? wp_get_attachment_image_url( $id, 'large' ) : get_template_directory_uri() . '/assets/img/' . $slug . '.jpg'; }; ?>
<section id="come" style="border-top: 1px solid var(--line); padding: 56px 0 72px">
<div class="fl-in-come" style="display: flex; justify-content: center; align-items: baseline; gap: 16px; margin: 0 0 32px">
<p class="m" style="margin: 0; color: var(--mute)">Come si lavora</p>
<span class="m cw-hint" aria-hidden="true" style="color: var(--mute)">· scorri →</span>
</div>
<ol class="cw" tabindex="0" aria-label="Come si lavora, in quattro passi">
<li>
<figure style="position: relative; margin: 0; aspect-ratio: 4 / 5; overflow: hidden; background: var(--card)">
<img src="<?php echo esc_url( $filo_img( 'lavoro-caffe' ) ); ?>" alt="Una tazza nera su un tavolo chiaro, accanto a una pallina vermiglia" width="900" height="1125" loading="lazy" style="display: block; width: 100%; height: 100%; object-fit: cover">
<div style="position: absolute; left: 0; right: 0; top: 0; padding: 18px 20px 56px; background: linear-gradient(rgba(243,240,232,.94), rgba(243,240,232,.7) 55%, rgba(243,240,232,0))">
<p class="m" style="margin: 0 0 6px; color: #C23A24">01</p>
<h3 class="h" style="margin: 0; font-size: 24px; font-weight: 600; line-height: 1.05; color: #151411">Un caffè</h3>
</div>
</figure>
<p style="margin: 14px 0 0; font-size: 17px; line-height: 1.5">Anche a distanza. Racconti cosa fai, e qui si ascolta più di quanto si parli.</p>
</li>
<li>
<figure style="position: relative; margin: 0; aspect-ratio: 4 / 5; overflow: hidden; background: var(--card)">
<img src="<?php echo esc_url( $filo_img( 'lavoro-progetto' ) ); ?>" alt="Uno schizzo a matita di un sito su un foglio crema, con una matita e un filo vermiglio" width="900" height="1125" loading="lazy" style="display: block; width: 100%; height: 100%; object-fit: cover">
<div style="position: absolute; left: 0; right: 0; top: 0; padding: 18px 20px 56px; background: linear-gradient(rgba(243,240,232,.94), rgba(243,240,232,.7) 55%, rgba(243,240,232,0))">
<p class="m" style="margin: 0 0 6px; color: #C23A24">02</p>
<h3 class="h" style="margin: 0; font-size: 24px; font-weight: 600; line-height: 1.05; color: #151411">Il progetto su carta</h3>
</div>
</figure>
<p style="margin: 14px 0 0; font-size: 17px; line-height: 1.5">Pagine, parole, tempi e preventivo, messi per iscritto prima di toccare il codice.</p>
</li>
<li>
<figure style="position: relative; margin: 0; aspect-ratio: 4 / 5; overflow: hidden; background: var(--card)">
<img src="<?php echo esc_url( $filo_img( 'web-portatile-marea' ) ); ?>" alt="Il sito di prova di una libreria, a riquadri colorati, sullo schermo di un portatile, con un filo vermiglio che esce dalla base" width="900" height="1125" loading="lazy" style="display: block; width: 100%; height: 100%; object-fit: cover">
<div style="position: absolute; left: 0; right: 0; top: 0; padding: 18px 20px 56px; background: linear-gradient(rgba(243,240,232,.94), rgba(243,240,232,.7) 55%, rgba(243,240,232,0))">
<p class="m" style="margin: 0 0 6px; color: #C23A24">03</p>
<h3 class="h" style="margin: 0; font-size: 24px; font-weight: 600; line-height: 1.05; color: #151411">La costruzione</h3>
</div>
</figure>
<p style="margin: 14px 0 0; font-size: 17px; line-height: 1.5">Vedi il sito crescere su un indirizzo di prova, lo correggiamo insieme, poi si accende anche su Google.</p>
</li>
<li>
<figure style="position: relative; margin: 0; aspect-ratio: 4 / 5; overflow: hidden; background: var(--card)">
<img src="<?php echo esc_url( $filo_img( 'lavoro-chiavi' ) ); ?>" alt="Un mazzo di chiavi antiche legate con un filo vermiglio, su un tavolo chiaro" width="900" height="1125" loading="lazy" style="display: block; width: 100%; height: 100%; object-fit: cover">
<div style="position: absolute; left: 0; right: 0; top: 0; padding: 18px 20px 56px; background: linear-gradient(rgba(243,240,232,.94), rgba(243,240,232,.7) 55%, rgba(243,240,232,0))">
<p class="m" style="margin: 0 0 6px; color: #C23A24">04</p>
<h3 class="h" style="margin: 0; font-size: 24px; font-weight: 600; line-height: 1.05; color: #151411">Le chiavi</h3>
</div>
</figure>
<p style="margin: 14px 0 0; font-size: 17px; line-height: 1.5">Ricevi sito, accessi e un libretto d’istruzioni scritto per esseri umani. Se vuoi, la bottega tiene accesa la luce.</p>
</li>
</ol>
</section>



<?php get_template_part( 'template-parts/racconto', 'home' ); ?>

<section id="aperta" style="border-top: 1px solid var(--ink); padding: 64px 0 80px">
<?php $filo_ap = function ( $slug ) { $a = get_posts( array( 'post_type' => 'attachment', 'name' => $slug, 'posts_per_page' => 1 ) ); return $a ? wp_get_attachment_image_url( $a[0]->ID, 'large' ) : get_template_directory_uri() . '/assets/img/' . $slug . '.jpg'; }; ?>
<div class="ap-grid">
<div>
<p class="m fl-in-ap" style="margin: 0 0 14px; color: var(--mute)">Bottega aperta</p>
<h2 class="h fl-in-ap" style="margin: 0; font-size: clamp(34px, 4.4vw, 56px); line-height: 1; font-weight: 600">Sul banco,<br>per chi passa.</h2>
<p class="fl-in-ap" style="margin: 20px 0 0; max-width: 20em; font-size: 18px; line-height: 1.5">Attrezzi gratuiti per chi ha un’attività da far trovare. Prendi quello che ti serve.</p>
<a href="<?php echo esc_url( filo_url( 'bottega-aperta' ) ); ?>" class="btn m fl-in-ap" style="margin-top: 28px">Tutto il banco</a>
</div>
<a class="ap-card" href="<?php echo esc_url( filo_url( 'bottega-aperta' ) ); ?>" style="display: block; background: var(--paper); border: 1px solid var(--line); color: inherit; text-decoration: none">
<div class="ap-img" style="overflow: hidden; background: var(--ph)"><img src="<?php echo esc_url( $filo_ap( 'aperta-telefono' ) ); ?>" alt="Uno smartphone nero appoggiato su un tavolo chiaro, con un filo vermiglio che ne esce" width="1200" height="1008" loading="lazy" style="display: block; width: 100%; height: 100%; object-fit: cover; object-position: center 55%"></div>
<div style="padding: 20px 22px 24px">
<span class="m" style="color: var(--accent)">Il test</span>
<span class="h" style="display: block; margin-top: 8px; font-size: 26px; font-weight: 600; line-height: 1.08">Ti trovano?</span>
<span class="m" style="display: inline-block; margin-top: 16px; border-bottom: 1px solid var(--accent)">Fai il test →</span>
</div>
</a>
<a class="ap-card" href="<?php echo esc_url( filo_url( 'bottega-aperta' ) ); ?>" style="display: block; background: var(--paper); border: 1px solid var(--line); color: inherit; text-decoration: none">
<div class="ap-img" style="overflow: hidden; background: var(--ph)"><img src="<?php echo esc_url( $filo_ap( 'aperta-mappa' ) ); ?>" alt="Una vecchia mappa stradale in penombra, attraversata da un filo vermiglio accanto a uno spillo rosso" width="1200" height="1008" loading="lazy" style="display: block; width: 100%; height: 100%; object-fit: cover; object-position: center 30%"></div>
<div style="padding: 20px 22px 24px">
<span class="m" style="color: var(--accent)">La guida</span>
<span class="h" style="display: block; margin-top: 8px; font-size: 26px; font-weight: 600; line-height: 1.08">La tua scheda Google, in ordine</span>
<span class="m" style="display: inline-block; margin-top: 16px; border-bottom: 1px solid var(--accent)">Leggi la guida →</span>
</div>
</a>
</div>
</section>

<section style="padding: clamp(56px, 9vw, 104px) 0 0; text-align: center">
<blockquote class="fl-quote" style="margin: 0 auto; max-width: 22em; font-style: italic; font-size: clamp(26px, 3.4vw, 40px); line-height: 1.25">«Un sito è una bottega con la porta sempre aperta: conviene che dentro ci sia qualcuno capace di dire buongiorno.»</blockquote>
</section>

<section id="scrivimi" style="padding: clamp(56px, 9vw, 104px) 0; display: flex; justify-content: center">
<div style="width: 100%; max-width: 620px; background: var(--frame); color: #151411; padding: clamp(28px, 5vw, 48px); box-shadow: 0 1px 2px rgba(0,0,0,.08), 0 14px 40px rgba(0,0,0,.1); transform: rotate(-.6deg)">
<p class="m" style="margin: 0 0 16px; color: #5E5A52">Scrivi alla bottega</p>
<h2 class="h" style="margin: 0 0 12px; font-size: clamp(32px, 4vw, 48px); line-height: 1; font-weight: 600">Lascia due righe.</h2>
<p style="margin: 0 0 28px; font-size: 18px; line-height: 1.5; color: #3A3732">Bastano il tuo nome, una mail e qualche parola su cosa ti serve. Risponde una persona, di solito entro un giorno.</p>
<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display: flex; flex-direction: column; gap: 18px; position: relative" data-form-el>
<?php filo_form_fields( 'home' ); filo_form_notice( 'home' ); ?>
<label class="m" style="color: #5E5A52; display: flex; flex-direction: column; gap: 4px">Nome<input class="field" type="text" name="nome" required maxlength="120"></label>
<label class="m" style="color: #5E5A52; display: flex; flex-direction: column; gap: 4px">Email<input class="field" type="email" name="email" required maxlength="160"></label>
<label class="m" style="color: #5E5A52; display: flex; flex-direction: column; gap: 4px">Di cosa si tratta<textarea class="field" name="messaggio" required maxlength="5000" rows="3" style="resize: vertical"></textarea></label>
<label style="display: flex; gap: 10px; align-items: flex-start; font-size: 16px; line-height: 1.45; color: #3A3732; cursor: pointer"><input type="checkbox" name="privacy" value="1" required style="width: 20px; height: 20px; margin: 2px 0 0; accent-color: #D9432B"><span>Ho letto l’<a href="<?php echo esc_url( filo_privacy_url() ); ?>" style="color: #151411; border-bottom: 1px solid #D9432B">informativa sulla privacy</a> e accetto che Filo usi questi dati solo per rispondermi.</span></label>
<div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 16px; margin-top: 8px">
<button type="submit" class="m" style="min-height: 44px; padding: 0 24px; background: #151411; color: #F3F0E8; border: 0; cursor: pointer">Invia</button>
<span style="font-style: italic; font-size: 17px; color: #3A3732">oppure: <a href="<?php echo esc_url( 'mailto:' . filo_opt( 'email' ) ); ?>" style="color: #151411; border-bottom: 1px solid #D9432B"><?php echo esc_html( filo_opt( 'email' ) ); ?></a> · <a href="<?php echo esc_url( filo_wa_url() ); ?>" style="color: #151411; border-bottom: 1px solid #D9432B">WhatsApp</a></span>
</div>
</form>
</div>
</section>
<script>/* Anime.js 4.5.0, MIT, © Julian Garnier – animejs.com */
(()=>{var qr=Object.defineProperty;var Zr=(e,t)=>{for(var s in t)qr(e,s,{get:t[s],enumerable:!0})};var Mt=typeof window<"u",Jt=Mt?window:null,et=Mt?document:null,X={OBJECT:0,ATTRIBUTE:1,CSS:2,TRANSFORM:3,CSS_VAR:4},w={NUMBER:0,UNIT:1,COLOR:2,COMPLEX:3},ht={NONE:0,AUTO:1,FORCE:2},G={replace:0,none:1,blend:2},xs=Symbol(),Ut=Symbol(),Se=Symbol(),ue=Symbol(),qe=Symbol(),E=1e-11,Oe=1e12,Bt=1e3,$e=240,zt="",Qs="var(",ke=[],Ze=(()=>{let e=new Map;return e.set("x","translateX"),e.set("y","translateY"),e.set("z","translateZ"),e})(),Ce=["perspective","translateX","translateY","translateZ","rotate","rotateX","rotateY","rotateZ","scale","scaleX","scaleY","scaleZ","skew","skewX","skewY"],tr=Ce.reduce((e,t)=>({...e,[t]:t+"("}),{}),k=()=>{},er=e=>e,sr=/\)\s*[-.\d]/,rr=/(^#([\da-f]{3}){1,2}$)|(^#([\da-f]{4}){1,2}$)/i,ir=/rgb\(\s*(\d+)\s*,\s*(\d+)\s*,\s*(\d+)\s*\)/i,nr=/rgba\(\s*(\d+)\s*,\s*(\d+)\s*,\s*(\d+)\s*,\s*(-?\d+|-?\d*.\d+)\s*\)/i,or=/hsl\(\s*(-?\d+|-?\d*.\d+)\s*,\s*(-?\d+|-?\d*.\d+)%\s*,\s*(-?\d+|-?\d*.\d+)%\s*\)/i,ar=/hsla\(\s*(-?\d+|-?\d*.\d+)\s*,\s*(-?\d+|-?\d*.\d+)%\s*,\s*(-?\d+|-?\d*.\d+)%\s*,\s*(-?\d+|-?\d*.\d+)\s*\)/i,vs=/[-+]?\d*\.?\d+(?:e[-+]?\d)?/gi,Je=/^([-+]?\d*\.?\d+(?:e[-+]?\d+)?)([a-z]+|%)$/i,lr=/([a-z])([A-Z])/g,Ge=/(\*=|\+=|-=)/,cr=/var\(\s*(--[\w-]+)(?:\s*,\s*([^)]+))?\s*\)/;var we={id:null,keyframes:null,playbackEase:null,playbackRate:1,frameRate:$e,loop:0,reversed:!1,alternate:!1,autoplay:!0,persist:!1,duration:Bt,delay:0,loopDelay:0,ease:"out(2)",composition:G.replace,modifier:er,onBegin:k,onBeforeUpdate:k,onUpdate:k,onLoop:k,onPause:k,onComplete:k,onRender:k},de={current:null,root:et},y={defaults:we,precision:4,timeScale:1,tickThreshold:200,editor:null},Ss={version:"4.5.0",engine:null};Mt&&(Jt.AnimeJS||(Jt.AnimeJS=[]),Jt.AnimeJS.push(Ss));var Cs=e=>e.replace(lr,"$1-$2").toLowerCase(),kt=(e,t)=>e.indexOf(t)===0,re=Date.now,Xt=Array.isArray,Gt=e=>e&&e.constructor===Object,mt=e=>typeof e=="number"&&!isNaN(e),pt=e=>typeof e=="string",gt=e=>typeof e=="function",p=e=>typeof e>"u",Kt=e=>p(e)||e===null,Ee=e=>Mt&&e instanceof SVGElement,ws=e=>rr.test(e),Es=e=>kt(e,"rgb"),Rs=e=>kt(e,"hsl"),dr=e=>ws(e)||(Es(e)||Rs(e))&&(e[e.length-1]===")"||!sr.test(e)),Ve=e=>!y.defaults.hasOwnProperty(e),Jr=["opacity","rotate","overflow","color"],fr=(e,t)=>{if(Jr.includes(t))return!1;if(e.getAttribute(t)||t in e){if(t==="scale"){let s=e.parentNode;return s&&s.tagName==="filter"}return!0}},Ke=e=>pt(e)?parseFloat(e):e,ge=Math.pow,fe=Math.sqrt,hr=Math.sin,mr=Math.cos,Le=Math.abs;var _e=Math.floor,pr=Math.asin;var gr=Math.atan2,Te=Math.PI,ur=Math.round,Pt=(e,t,s)=>e<t?t:e>s?s:e,S=(e,t)=>{if(t<0)return e;if(!t)return ur(e);let s=10**t;return ur(e*s)/s};var ie=(e,t,s)=>s===1?t:s===0?e:e+(t-e)*s,ye=e=>e===1/0?Oe:e===-1/0?-Oe:e,ne=e=>e<=E?E:ye(S(e,11)),ut=e=>Xt(e)?[...e]:e,je=(e,t)=>{let s={...e};for(let r in t){let i=e[r];s[r]=p(i)?t[r]:i}return s},F=(e,t,s,r="_prev",i="_next")=>{let n=e._head,o=i;for(s&&(n=e._tail,o=r);n;){let l=n[o];t(n),n=l}},qt=(e,t,s="_prev",r="_next")=>{let i=t[s],n=t[r];i?i[r]=n:e._head=n,n?n[s]=i:e._tail=i,t[s]=null,t[r]=null},Vt=(e,t,s,r="_prev",i="_next")=>{let n=e._tail;for(;n&&s&&s(n,t);)n=n[r];let o=n?n[i]:e._head;n?n[i]=t:e._head=t,o?o[r]=t:e._tail=t,t[r]=n,t[i]=o};var _r=(e,t,s)=>{let r=e.style.transform;if(r){let i=e[ue],n=0,o=r.length,l;for(;n<o;){for(;n<o&&r.charCodeAt(n)===32;)n++;if(n>=o)break;let c=n;for(;n<o&&r.charCodeAt(n)!==40;)n++;if(n>=o)break;let u=r.substring(c,n),d=1,f=n+1,h=-1,g=-1;for(n++;n<o&&d>0;){let b=r.charCodeAt(n);b===40?d++:b===41?d--:b===44&&d===1&&(h===-1?h=n:g===-1&&(g=n)),n++}let _=n-1;u==="translate"||u==="translate3d"?(h===-1?i.translateX=r.substring(f,_).trim():(i.translateX=r.substring(f,h).trim(),g===-1?i.translateY=r.substring(h+1,_).trim():(i.translateY=r.substring(h+1,g).trim(),i.translateZ=r.substring(g+1,_).trim())),l=r.substring(f,_)):u==="scale"||u==="scale3d"?h===-1?i.scale=r.substring(f,_).trim():(i.scaleX=r.substring(f,h).trim(),g===-1?i.scaleY=r.substring(h+1,_).trim():(i.scaleY=r.substring(h+1,g).trim(),i.scaleZ=r.substring(g+1,_).trim())):i[u]=r.substring(f,_)}if(t==="translate3d"&&l)return s&&(s[t]=l),l;let a=i[t];if(!p(a))return s&&(s[t]=a),a}return t==="translate3d"?"0px, 0px, 0px":t==="rotate3d"?"0, 0, 0, 0deg":kt(t,"scale")?"1":kt(t,"rotate")||kt(t,"skew")?"0deg":"0px"},Qe=e=>{let t=zt;for(let s=0,r=Ce.length;s<r;s++){let i=Ce[s],n=e[i];if(n!==void 0){if(i==="translateX"){let o=e.translateY;if(o!==void 0){let l=e.translateZ;l!==void 0?(t+=`translate3d(${n},${o},${l}) `,s+=2):(t+=`translate(${n},${o}) `,s+=1);continue}}if(i==="scaleX"&&e.scale===void 0){let o=e.scaleY;if(o!==void 0){let l=e.scaleZ;l!==void 0?(t+=`scale3d(${n},${o},${l}) `,s+=2):(t+=`scale(${n},${o}) `,s+=1);continue}}t+=`${tr[i]}${n}) `}i==="rotateZ"&&e.rotate3d!==void 0&&(t+=`rotate3d(${e.rotate3d}) `)}return e.matrix!==void 0&&(t+=`matrix(${e.matrix}) `),e.matrix3d!==void 0&&(t+=`matrix3d(${e.matrix3d}) `),t};var As=[];function ts(e,t){if(!e)return null;let s=As.length;t:for(let r=0;r<s;r++){let i=As[r];if(i.detect&&!i.detect(e))continue;let n=i.targetAdapters;for(let o=0,l=n.length;o<l;o++){let a=n[o];if(a.detect(e)){let c=a.props[t];if(c&&(!c.gate||c.gate(e)))return c;break t}}}for(let r=0;r<s;r++){let i=As[r];if(i.detect&&!i.detect(e))continue;let n=i.propertyResolvers;for(let o=0,l=n.length;o<l;o++){let a=n[o](e,t);if(a)return a}}return null}var Gr=e=>{let t=ir.exec(e)||nr.exec(e),s=p(t[4])?1:+t[4];return[+t[1],+t[2],+t[3],s]},Kr=e=>{let t=e.length,s=t===4||t===5;return[+("0x"+e[1]+e[s?1:2]),+("0x"+e[s?2:3]+e[s?2:4]),+("0x"+e[s?3:5]+e[s?3:6]),t===5||t===9?+(+("0x"+e[s?4:7]+e[s?4:8])/255).toFixed(3):1]},Ps=(e,t,s)=>(s<0&&(s+=1),s>1&&(s-=1),s<1/6?e+(t-e)*6*s:s<1/2?t:s<2/3?e+(t-e)*(2/3-s)*6:e),jr=e=>{let t=or.exec(e)||ar.exec(e),s=+t[1]/360,r=+t[2]/100,i=+t[3]/100,n=p(t[4])?1:+t[4],o,l,a;if(r===0)o=l=a=i;else{let c=i<.5?i*(1+r):i+r-i*r,u=2*i-c;o=S(Ps(u,c,s+1/3)*255,0),l=S(Ps(u,c,s)*255,0),a=S(Ps(u,c,s-1/3)*255,0)}return[o,l,a,n]},Tr=e=>Es(e)?Gr(e):ws(e)?Kr(e):Rs(e)?jr(e):[0,0,0,1];var z=(e,t)=>p(e)?t:e,yr=(e,t)=>{let s=e.match(cr),r=t[Ut]?t:document.documentElement,i=getComputedStyle(r)?.getPropertyValue(s[1]);return(!i||i.trim()===zt)&&s[2]&&(i=s[2].trim()),i||0},jt=(e,t,s,r,i,n)=>{if(gt(e)){if(!i){let l=e(t,s,r,n);return isNaN(+l)?l||0:+l}let o=()=>{let l=e(t,s,r,n);return isNaN(+l)?l||0:+l};return i.func=o,o()}if(pt(e)&&kt(e,Qs)){if(!i)return yr(e,t);let o=()=>yr(e,t);return i.func=o,o()}return e},Me=(e,t)=>e[Ut]?e[Se]&&fr(e,t)?X.ATTRIBUTE:Ce.includes(t)||Ze.get(t)?X.TRANSFORM:kt(t,"--")?X.CSS_VAR:t in e.style?X.CSS:t in e?X.OBJECT:X.ATTRIBUTE:X.OBJECT,br=(e,t,s)=>{let r=e.style[t];r&&s&&(s[t]=r);let i=r||getComputedStyle(e[qe]||e).getPropertyValue(t);return i==="auto"?"0":i},Qt=(e,t,s,r)=>{let i=p(s)?Me(e,t):s,n=ts(e,t);if(n){let o=n.get(e);return o&&r&&(r[t]=o),o??0}if(i===X.OBJECT){let o=e[t];return o&&r&&(r[t]=o),o||0}if(i===X.ATTRIBUTE){let o=e.getAttribute(t);return o&&r&&(r[t]=o),o}return i===X.TRANSFORM?_r(e,t,r):i===X.CSS_VAR?br(e,t,r).trimStart():br(e,t,r)},te=(e,t,s)=>s==="-"?e-t:s==="+"?e+t:e*t,es=()=>({t:w.NUMBER,n:0,u:null,o:null,d:null,s:null}),vt=(e,t)=>{if(t.t=w.NUMBER,t.n=0,t.u=null,t.o=null,t.d=null,t.s=null,!e)return t;let s=+e;if(!isNaN(s))return t.n=s,t;let r=e;r[1]==="="&&(t.o=r[0],r=r.slice(2));let i=r.includes(" ")?!1:Je.exec(r);if(i)return t.t=w.UNIT,t.n=+i[1],t.u=i[2],t;if(t.o)return t.n=+r,t;if(dr(r))return t.t=w.COLOR,t.d=Tr(r),t;{let n=r.match(vs);return t.t=w.COMPLEX,t.d=n?n.map(Number):[],t.s=r.split(vs)||[],t}},Ns=(e,t)=>(t.t=e._valueType,t.n=e._toNumber,t.u=e._unit,t.o=null,t.d=ut(e._toNumbers),t.s=ut(e._strings),t),nt=es(),ss=(e,t,s)=>{let r=e._modifier,i=e._fromNumbers,n=e._toNumbers,o=e._strings,l=o[0];for(let a=0,c=n.length;a<c;a++){let u=r(S(ie(i[a],n[a],t),s)),d=o[a+1];l+=`${d?u+d:u}`,e._numbers[a]=u}return l};var Ue=(e,t,s,r,i)=>{let n=e.parent,o=e.duration,l=e.completed,a=e.iterationDuration,c=e.iterationCount,u=e._currentIteration,d=e._loopDelay,f=e._reversed,h=e._alternate,g=e._hasChildren,_=e._delay,b=e._currentTime,T=_+a,C=t-_,V=Pt(b,-_,o),P=Pt(C,-_,o),I=C-b,N=P>0,K=P>=o,wt=o<=E,Et=i===ht.FORCE,Z=0,st=C,J=0;if(c>1){let Q=a+(K?0:d),rt=~~(P/Q);e._currentIteration=Pt(rt,0,c),K&&e._currentIteration--,Z=e._currentIteration%2,st=P-rt*Q||0}let Tt=f^(h&&Z),v=e._ease,Y=K?Tt?0:o:Tt?a-st:st;v&&(Y=a*v(Y/a)||0);let j=(n?n.backwards:C<b)?!Tt:!!Tt;if(e._currentTime=C,e._iterationTime=Y,e.backwards=j,N&&!e.began?(e.began=!0,!s&&!(n&&(j||!n.began))&&e.onBegin(e)):C<=0&&(e.began=!1),!s&&!g&&N&&e._currentIteration!==u&&e.onLoop(e),Et||i===ht.AUTO&&(t>=(n&&_>0?0:_)&&t<=T||t<=_&&V>_||t>=T&&V!==o)||Y>=T&&V!==o||Y<=_&&V>0&&!K||t<=V&&V===o&&l||K&&!l&&wt){if(N&&(e.computeDeltaTime(V),s||e.onBeforeUpdate(e)),!g){let Q=Et||(j?I*-1:I)>=y.tickThreshold,rt=S(e._offset+(n?n._offset:0)+_+Y,12),m=e._head,L,lt,St,le,Zt=0;for(;m;){let Nt=m._composition,O=m._currentTime,Ot=m._changeDuration,Rt=m._absoluteStartTime+m._changeDuration,M=m._nextRep,At=m._prevRep,Ct=Nt!==G.none,A=At?At._absoluteStartTime+At._changeDuration:0,W=At&&At.parent!==m.parent,yt=!M||M._isOverridden?Rt:M.parent===m.parent?Rt+M._delay:M._absoluteStartTime<M._absoluteUpdateStartTime?M._absoluteStartTime:M._absoluteUpdateStartTime;if((Q||(O!==Ot||rt<=yt||At&&!W&&(!M||M.parent!==m.parent))&&(O!==0||rt>=m._absoluteStartTime||W&&!m._hasFromValue&&!At._isOverridden&&rt>=A||M&&!M._isOverridden&&M.parent===m.parent&&M._currentTime!==0&&Y<M._startTime))&&(!At||W||Y>=m._startTime)&&(!Ct||!m._isOverridden&&(!m._isOverlapped||rt<=Rt)&&(!M||M._isOverridden||rt<=yt)&&(!At||At._isOverridden||(W?rt>=m._absoluteStartTime||!m._hasFromValue&&rt>=A:rt>=A+m._delay)))){let bt=m._currentTime=Pt(Y-m._startTime,0,Ot),H=m._ease(bt/m._updateDuration),tt=m._modifier,dt=m._valueType,ct=m._tweenType,Ft=ct===X.OBJECT,ot=dt===w.NUMBER,ft=ot&&Ft||H===0||H===1?-1:y.precision,D,q;if(ot)D=q=tt(S(ie(m._fromNumber,m._toNumber,H),ft));else if(dt===w.UNIT)q=tt(S(ie(m._fromNumber,m._toNumber,H),ft)),D=`${q}${m._unit}`;else if(dt===w.COLOR){let B=m._numbers,it=m._fromNumbers,U=m._toNumbers,xt=1-H,at=it[0],ce=it[1],Yt=it[2],ve=U[0],pe=U[1],Fe=U[2];B[0]=tt(Math.sqrt(at*at*xt+ve*ve*H)),B[1]=tt(Math.sqrt(ce*ce*xt+pe*pe*H)),B[2]=tt(Math.sqrt(Yt*Yt*xt+Fe*Fe*H)),B[3]=tt(ie(it[3],U[3],H)),(!m._setter||r)&&(D=`rgba(${S(B[0],0)},${S(B[1],0)},${S(B[2],0)},${B[3]})`)}else dt===w.COMPLEX&&(D=ss(m,H,ft));if(Ct&&(m._number=q),!r&&Nt!==G.blend){let B=m.property;L=m.target,m._setter?m._setter(L,q,m):Ft?L[B]=D:ct===X.ATTRIBUTE?L.setAttribute(B,D):(lt=L.style,ct===X.TRANSFORM?(L!==St&&(St=L,le=L[ue]),le[B]=D,Zt=1):ct===X.CSS?lt[B]=D:ct===X.CSS_VAR&&lt.setProperty(B,D)),N&&(J=1)}else m._value=D}else O&&At&&!W&&Y<m._startTime&&(m._currentTime=0);Zt&&m._renderTransforms&&(lt.transform=Qe(le),Zt=0),m=m._next}!s&&J&&e.onRender(e)}!s&&N&&e.onUpdate(e)}return n&&wt?!s&&(n.began&&!j&&C>0&&!l||j&&C<=E&&l)&&(e.onComplete(e),e.completed=!j):N&&K?c===1/0?e._startTime+=e.duration:e._currentIteration>=c-1&&(e.paused=!0,!l&&!g&&(e.completed=!0,!s&&!(n&&(j||!n.began))&&(e.onComplete(e),e._resolve(e)))):e.completed=!1,J},ee=(e,t,s,r,i)=>{let n=e._currentIteration;if(Ue(e,t,s,r,i),e._hasChildren){let o=e,l=o.backwards,a=r?t:o._iterationTime,c=re(),u=0,d=!0;if(!r&&o._currentIteration!==n){let f=o.iterationDuration;F(o,h=>{if(!l)!h.completed&&!h.backwards&&h._currentTime<h.iterationDuration&&Ue(h,f,s,1,ht.FORCE),h.began=!1,h.completed=!1;else{let g=h.duration,_=h._offset+h._delay,b=_+g;!s&&g<=E&&(!_||b===f)&&h.onComplete(h)}}),s||o.onLoop(o)}F(o,f=>{let h=S((a-f._offset)*f._speed,12);if(l&&h>f._delay+f.duration)return;let g=f._fps<o._fps?f.requestTick(c):i;u+=Ue(f,h,s,r,g),!f.completed&&d&&(d=!1)},l),!s&&u&&o.onRender(o),(d||l)&&o._currentTime>=o.duration&&(o.paused=!0,o.completed||(o.completed=!0,s||(o.onComplete(o),o._resolve(o))))}};var xr={},Re=(e,t,s)=>{if(s===X.TRANSFORM){let r=Ze.get(e);return r||e}else if(s===X.CSS||s===X.ATTRIBUTE&&Ee(t)&&e in t.style){let r=xr[e];if(r)return r;{let i=e&&Cs(e);return xr[e]=i,i}}else return e},Be=(e,t=!1)=>{if(e._hasChildren)F(e,s=>Be(s,t),!0);else{let s=e;s.pause(),F(s,r=>{let i=r.property,n=r.target,o=r._tweenType,l=r._inlineValue,a=Kt(l)||l===zt;if(r._setter){if(!t&&!a){if(vt(l,nt),nt.d){let c=nt.d,u=r._numbers;for(let d=0,f=c.length;d<f;d++)u[d]=c[d]}else r._number=nt.n;r._setter(r.target,r._number,r)}}else if(o===X.OBJECT)!t&&!a&&(n[i]=l);else if(n[Ut])if(o===X.ATTRIBUTE)t||(a?n.removeAttribute(i):n.setAttribute(i,l));else{let c=n.style;if(o===X.TRANSFORM){let u=n[ue];a?delete u[i]:u[i]=l,r._renderTransforms&&(Object.keys(u).length?c.transform=Qe(u):c.removeProperty("transform"))}else a?c.removeProperty(Cs(i)):c[i]=l}n[Ut]&&s._tail===r&&s.targets.forEach(c=>{c.getAttribute&&c.getAttribute("style")===zt&&c.removeAttribute("style")})})}return e};var Ae=class{constructor(t=0){this.deltaTime=0,this._currentTime=t,this._lastTickTime=t,this._startTime=t,this._lastTime=t,this._frameDuration=Bt/$e,this._fps=$e,this._speed=1,this._hasChildren=!1,this._head=null,this._tail=null}get fps(){return this._fps}set fps(t){let s=+t,r=s<E?E:s,i=Bt/r;r>we.frameRate&&(we.frameRate=r),this._fps=r,this._frameDuration=i}get speed(){return this._speed}set speed(t){let s=+t;this._speed=s<E?E:s}requestTick(t){let s=this._frameDuration,r=t-this._lastTickTime,i=s*.25,n=i<4?i:4;return r+n<s?ht.NONE:(this._lastTickTime=r>=s?t-r%s:t,ht.AUTO)}computeDeltaTime(t){let s=t-this._lastTime;return this.deltaTime=s,this._lastTime=t,s}};var oe={animation:null,update:k},vr=e=>{let t=oe.animation;return t||(t={duration:E,computeDeltaTime:k,_offset:0,_delay:0,_head:null,_tail:null},oe.animation=t,oe.update=()=>{e.forEach(s=>{for(let r in s){let i=s[r],n=i._head;if(n){let o=n._valueType,l=o===w.COMPLEX||o===w.COLOR?ut(n._fromNumbers):null,a=n._fromNumber,c=i._tail;for(;c&&c!==n;){if(l)for(let u=0,d=c._numbers.length;u<d;u++)l[u]+=c._numbers[u];else a+=c._number;c=c._prevAdd}n._toNumber=a,n._toNumbers=l}}}),Ue(t,1,1,0,ht.FORCE)}),t};var Sr=Mt?requestAnimationFrame:setImmediate,Qr=Mt?cancelAnimationFrame:clearImmediate,Ds=class extends Ae{constructor(t){super(t),this.useDefaultMainLoop=!0,this.pauseOnDocumentHidden=!0,this.defaults=we,this.paused=!0,this.reqId=0}update(){let t=this._currentTime=re();if(this.requestTick(t)){this.computeDeltaTime(t);let s=this._speed,r=this._fps,i=this._head;for(;i;){let n=i._next;i.paused?(qt(this,i),this._hasChildren=!!this._tail,i._running=!1,i.completed&&!i._cancelled&&i.cancel()):ee(i,(t-i._startTime)*i._speed*s,0,0,i._fps<r?i.requestTick(t):ht.AUTO),i=n}oe.update()}}wake(){return this.useDefaultMainLoop&&!this.reqId&&(this.requestTick(re()),this.reqId=Sr(Cr)),this}pause(){if(this.reqId)return this.paused=!0,ti()}resume(){if(this.paused)return this.paused=!1,F(this,t=>t.resetTime()),this.wake()}get speed(){return this._speed*(y.timeScale===1?1:Bt)}set speed(t){let s=t*y.timeScale;this._speed!==s&&(this._speed=s,F(this,r=>r.speed=r._speed))}get timeUnit(){return y.timeScale===1?"ms":"s"}set timeUnit(t){let r=t==="s",i=r?.001:1;if(y.timeScale!==i){y.timeScale=i,y.tickThreshold=200*i;let n=r?.001:Bt;this.defaults.duration*=n,this._speed*=n}}get precision(){return y.precision}set precision(t){y.precision=t}},_t=(()=>{let e=new Ds(re());return Mt&&(Ss.engine=e,et.addEventListener("visibilitychange",()=>{e.pauseOnDocumentHidden&&(et.hidden?e.pause():e.resume())})),e})(),Cr=()=>{_t._head?(_t.reqId=Sr(Cr),_t.update()):_t.reqId=0},ti=()=>(Qr(_t.reqId),_t.reqId=0,_t);var rs={_rep:new WeakMap,_add:new Map},Xe=(e,t,s="_rep")=>{let r=rs[s],i=r.get(e);return i||(i={},r.set(e,i)),i[t]?i[t]:i[t]={_head:null,_tail:null}},ei=(e,t)=>e._isOverridden||e._absoluteStartTime>t._absoluteStartTime,ze=e=>{e._isOverlapped=1,e._isOverridden=1,e._changeDuration=E,e._currentTime=E},is=(e,t)=>{let s=e._composition;if(s===G.replace){let r=e._absoluteStartTime;Vt(t,e,ei,"_prevRep","_nextRep");let i=e._prevRep;if(i){let n=i.parent,o=i._absoluteEndTime;if(e.parent.id!==n.id&&n.iterationCount>1&&o+(n.duration-n.iterationDuration)>r){ze(i);let c=i._prevRep;for(;c&&c.parent.id===n.id;)ze(c),c=c._prevRep}let l=e._absoluteUpdateStartTime;if(o>l){let c=i._startTime,u=o-(c+i._updateDuration),d=S(l-u-c,12);i._changeDuration=d,i._currentTime=d,i._isOverlapped=1,d<E&&ze(i)}let a=e.parent.parent;if(!a||a!==n.parent){let c=!0;if(F(n,u=>{u._isOverlapped||(c=!1)}),c){let u=n.parent;if(u){let d=!0;F(u,f=>{f!==n&&F(f,h=>{h._isOverlapped||(d=!1)})}),d&&u.cancel()}else n.cancel()}}}}else if(s===G.blend){let r=Xe(e.target,e.property,"_add"),i=vr(rs._add),n=r._head;n||(n={...e},n._composition=G.replace,n._updateDuration=E,n._startTime=0,n._numbers=ut(e._fromNumbers),n._number=0,n._next=null,n._prev=null,Vt(r,n),Vt(i,n));let o=e._toNumber;if(e._fromNumber=n._fromNumber-o,e._toNumber=0,e._numbers=ut(e._fromNumbers),e._number=0,n._fromNumber=o,e._toNumbers.length){let l=ut(e._toNumbers);l.forEach((a,c)=>{e._fromNumbers[c]=n._fromNumbers[c]-a,e._toNumbers[c]=0}),n._fromNumbers=l}Vt(r,e,null,"_prevAdd","_nextAdd")}return e},Fs=e=>{let t=e._composition;if(t!==G.none){let s=e.target,r=e.property,o=rs._rep.get(s)[r];if(qt(o,e,"_prevRep","_nextRep"),t===G.blend){let l=rs._add,a=l.get(s);if(!a)return;let c=a[r],u=oe.animation;qt(c,e,"_prevAdd","_nextAdd");let d=c._head;if(d&&d===c._tail){qt(c,d,"_prevAdd","_nextAdd"),qt(u,d);let f=!0;for(let h in a)if(a[h]._head){f=!1;break}f&&l.delete(s)}}}return e},wr=(e,t,s)=>{let r=!1;return F(t,i=>{let n=i.target;if(e.includes(n)){let o=i.property,l=i._tweenType,a=Re(s,n,l);(!a||a&&a===o)&&(i.parent._tail===i&&i._tweenType===X.TRANSFORM&&i._prev&&i._prev._tweenType===X.TRANSFORM&&(i._prev._renderTransforms=1),qt(t,i),Fs(i),r=!0)}},!0),r},Is=(e,t,s)=>{let r=t||_t,i;if(r._hasChildren){let n=0;F(r,o=>{if(!o._hasChildren)if(i=wr(e,o,s),i&&!o._head)o.cancel(),qt(r,o);else{let a=o._offset+o._delay+o.duration;a>n&&(n=a)}o._head?Is(e,o,s):o._hasChildren=!1},!0),p(r.iterationDuration)||(r.iterationDuration=n)}else i=wr(e,r,s);i&&!r._head&&(r._hasChildren=!1,r.cancel&&r.cancel())};var Er=e=>(e.paused=!0,e.began=!1,e.completed=!1,e),Os=e=>(e._cancelled&&(e._hasChildren?F(e,Os):F(e,t=>{t._composition!==G.none&&is(t,Xe(t.target,t.property))}),e._cancelled=0),e),Rr=0,si=(e,t)=>e._priority>t._priority,It=class extends Ae{constructor(t={},s=null,r=0){super(0),++Rr;let{id:i,delay:n,duration:o,reversed:l,alternate:a,loop:c,loopDelay:u,autoplay:d,frameRate:f,playbackRate:h,priority:g,onComplete:_,onLoop:b,onPause:T,onBegin:C,onBeforeUpdate:V,onUpdate:P}=t;de.current&&de.current.register(this);let I=s?0:_t._lastTickTime,N=s?s.defaults:y.defaults,K=gt(n)||p(n)?N.delay:+n,wt=gt(o)||p(o)?1/0:+o,Et=z(c,N.loop),Z=z(u,N.loopDelay),st=Et===!0||Et===1/0||Et<0?1/0:Et+1,J=0;s?J=r:(_t.reqId||_t.requestTick(re()),J=(_t._lastTickTime-_t._startTime)*y.timeScale),this.id=p(i)?Rr:i,this.parent=s,this.duration=ye((wt+Z)*st-Z)||E,this.backwards=!1,this.paused=!0,this.began=!1,this.completed=!1,this.onBegin=C||N.onBegin,this.onBeforeUpdate=V||N.onBeforeUpdate,this.onUpdate=P||N.onUpdate,this.onLoop=b||N.onLoop,this.onPause=T||N.onPause,this.onComplete=_||N.onComplete,this.iterationDuration=wt,this.iterationCount=st,this._autoplay=s?!1:z(d,N.autoplay),this._offset=J,this._delay=K,this._loopDelay=Z,this._iterationTime=0,this._currentIteration=0,this._resolve=k,this._running=!1,this._reversed=+z(l,N.reversed),this._reverse=this._reversed,this._cancelled=0,this._alternate=z(a,N.alternate),this._prev=null,this._next=null,this._lastTickTime=I,this._startTime=I,this._lastTime=I,this._fps=z(f,N.frameRate),this._speed=z(h,N.playbackRate),this._priority=+z(g,1)}get cancelled(){return!!this._cancelled}set cancelled(t){t?this.cancel():this.reset(!0).play()}get currentTime(){return Pt(S(this._currentTime,y.precision),-this._delay,this.duration)}set currentTime(t){let s=this.paused;this.pause().seek(+t),s||this.resume()}get iterationCurrentTime(){return Pt(S(this._iterationTime,y.precision),0,this.iterationDuration)}set iterationCurrentTime(t){this.currentTime=this.iterationDuration*this._currentIteration+t}get progress(){return Pt(S(this._currentTime/this.duration,10),0,1)}set progress(t){this.currentTime=this.duration*t}get iterationProgress(){return Pt(S(this._iterationTime/this.iterationDuration,10),0,1)}set iterationProgress(t){let s=this.iterationDuration;this.currentTime=s*this._currentIteration+s*t}get currentIteration(){return this._currentIteration}set currentIteration(t){this.currentTime=this.iterationDuration*Pt(+t,0,this.iterationCount-1)}get reversed(){return!!this._reversed}set reversed(t){t?this.reverse():this.play()}get speed(){return super.speed}set speed(t){super.speed=t,this.resetTime()}reset(t=!1){return Os(this),this._reversed&&!this._reverse&&(this.reversed=!1),this._iterationTime=this.iterationDuration,ee(this,0,1,~~t,ht.FORCE),Er(this),this._hasChildren&&F(this,Er),this}init(t=!1){this.fps=this._fps,this.speed=this._speed,!t&&this._hasChildren&&ee(this,this.duration,1,~~t,ht.FORCE),this.reset(t);let s=this._autoplay;return s===!0?this.resume():s&&!p(s.linked)&&s.link(this),this}resetTime(){let t=1/(this._speed*_t._speed);return this._startTime=re()-(this._currentTime+this._delay)*t,this}pause(){return this.paused?this:(this.paused=!0,this.onPause(this),this)}resume(){return this.paused?(this.paused=!1,this.duration<=E&&!this._hasChildren?ee(this,E,0,0,ht.FORCE):(this._running||(Vt(_t,this,si),_t._hasChildren=!0,this._running=!0),this.resetTime(),this._startTime-=12,_t.wake()),this):this}restart(){return this.reset().resume()}seek(t,s=0,r=0){Os(this),this.completed=!1;let i=this.paused;return this.paused=!0,ee(this,t+this._delay,~~s,~~r,ht.AUTO),i?this:this.resume()}alternate(){let t=this._reversed,s=this.iterationCount,r=this.iterationDuration,i=s===1/0?_e(Oe/r):s;return this._reversed=+(this._alternate&&!(i%2)?t:!t),s===1/0?this.iterationProgress=this._reversed?1-this.iterationProgress:this.iterationProgress:this.seek(r*i-this._currentTime),this.resetTime(),this}play(){return this._reversed&&this.alternate(),this.resume()}reverse(){return this._reversed||this.alternate(),this.resume()}cancel(){return this._hasChildren?F(this,t=>t.cancel(),!0):F(this,Fs),this._cancelled=1,this.pause()}stretch(t){let s=this.duration,r=ne(t);if(s===r)return this;let i=t/s,n=t<=E;return this.duration=n?E:r,this.iterationDuration=n?E:ne(this.iterationDuration*i),this._offset*=i,this._delay*=i,this._loopDelay*=i,this}revert(){ee(this,0,1,0,ht.AUTO);let t=this._autoplay;return t&&t.linked&&t.linked===this&&t.revert(),this.cancel()}complete(t=0){return this.seek(this.duration,t).cancel()}then(t=k){let s=this.then,r=()=>{this.then=null,t(this),this.then=s,this._resolve=k};return new Promise(i=>(this._resolve=()=>i(r()),this.completed&&this._resolve(),this))}};function Ar(e){let t=pt(e)?de.root.querySelectorAll(e):e;if(t instanceof NodeList||t instanceof HTMLCollection)return t}function Wt(e){if(Kt(e))return[];if(!Mt)return Xt(e)&&e.flat(1/0)||[e];if(Xt(e)){let s=e.flat(1/0),r=[];for(let i=0,n=s.length;i<n;i++){let o=s[i];if(!Kt(o)){let l=Ar(o);if(l)for(let a=0,c=l.length;a<c;a++){let u=l[a];if(!Kt(u)){let d=!1;for(let f=0,h=r.length;f<h;f++)if(r[f]===u){d=!0;break}d||r.push(u)}}else{let a=!1;for(let c=0,u=r.length;c<u;c++)if(r[c]===o){a=!0;break}a||r.push(o)}}}return r}let t=Ar(e);return t?Array.from(t):[e]}function Pe(e){let t=Wt(e),s=t.length;for(let r=0;r<s;r++){let i=t[r];if(!i[xs]){i[xs]=!0;let n=Ee(i);(i.nodeType||n)&&(i[Ut]=!0,i[Se]=n,i[ue]={})}}return t}var $s={deg:1,rad:180/Te,turn:360},Pr={},be=(e,t,s,r=!1)=>{let i=t.u,n=t.n;if(t.t===w.UNIT&&i===s)return t;let o=n+i+s,l=Pr[o];if(!p(l)&&!r)t.n=l;else{let a;if(i in $s)a=n*$s[i]/$s[s];else{let u=e.cloneNode(),d=e.parentNode,f=d&&d!==et?d:et.body;f.appendChild(u);let h=u.style;h.width=100+i;let g=u.offsetWidth||100;h.width=100+s;let _=u.offsetWidth||100,b=g/_;f.removeChild(u),a=b*n}t.n=a,Pr[o]=a}return t.t,w.UNIT,t.u=s,t};var Ht=e=>e;var We=(e=1.68)=>t=>ge(t,+e),Vs={in:e=>t=>e(t),out:e=>t=>1-e(1-t),inOut:e=>t=>t<.5?e(t*2)/2:1-e(t*-2+2)/2,outIn:e=>t=>t<.5?(1-e(1-t*2))/2:(e(t*2-1)+1)/2},ri=Te/2,Nr=Te*2,Dr={[zt]:We,Quad:We(2),Cubic:We(3),Quart:We(4),Quint:We(5),Sine:e=>1-mr(e*ri),Circ:e=>1-fe(1-e*e),Expo:e=>e?ge(2,10*e-10):0,Bounce:e=>{let t,s=4;for(;e<((t=ge(2,--s))-1)/11;);return 1/ge(4,3-s)-7.5625*ge((t*3-2)/22-e,2)},Back:(e=1.7)=>t=>(+e+1)*t*t*t-+e*t*t,Elastic:(e=1,t=.3)=>{let s=Pt(+e,1,10),r=Pt(+t,E,2),i=r/Nr*pr(1/s),n=Nr/r;return o=>o===0||o===1?o:-s*ge(2,-10*(1-o))*hr((1-o-i)*n)}},ks=(()=>{let e={linear:Ht,none:Ht};for(let t in Vs)for(let s in Dr){let r=Dr[s],i=Vs[t];e[t+s]=s===zt||s==="Back"||s==="Elastic"?(n,o)=>i(r(n,o)):i(r)}return e})(),ns={linear:Ht,none:Ht},ii=e=>{if(ns[e])return ns[e];if(e.indexOf("(")<=-1){let s=Vs[e]||e.includes("Back")||e.includes("Elastic")?ks[e]():ks[e];return s?ns[e]=s:Ht}else{let t=e.slice(0,-1).split("("),s=ks[t[0]];return s?ns[e]=s(...t[1].split(",")):Ht}},Fr=["steps(","irregular(","linear(","cubicBezier("],ae=e=>{if(pt(e)){for(let s=0,r=Fr.length;s<r;s++)if(kt(e,Fr[s]))return console.warn(`String syntax for \`ease: "${e}"\` has been removed from the core and replaced by importing and passing the easing function directly: \`ease: ${e}\``),Ht}return gt(e)?e:pt(e)?ii(e):Ht};var x=es(),R=es(),Ne={},os={func:null},as={func:null},ls=[null],De=[null,null],cs={to:null},ni=0,Ir=0,he,se,oi=(e,t)=>{let s={};if(Xt(e)){let r=[].concat(...e.map(i=>Object.keys(i))).filter(Ve);for(let i=0,n=r.length;i<n;i++){let o=r[i],l=e.map(a=>{let c={};for(let u in a){let d=a[u];Ve(u)?u===o&&(c.to=d):c[u]=d}return c});s[o]=l}}else{let r=z(t.duration,y.defaults.duration);Object.keys(e).map(n=>({o:parseFloat(n)/100,p:e[n]})).sort((n,o)=>n.o-o.o).forEach(n=>{let o=n.o,l=n.p;for(let a in l)if(Ve(a)){let c=s[a];c||(c=s[a]=[]);let u=o*r,d=c.length,f=c[d-1],h={to:l[a]},g=0;for(let _=0;_<d;_++)g+=c[_].duration;d===1&&(h.from=f.to),l.ease&&(h.ease=l.ease),h.duration=u-(d?g:0),c.push(h)}return n});for(let n in s){let o=s[n],l;for(let a=0,c=o.length;a<c;a++){let u=o[a],d=u.ease;u.ease=l||void 0,l=d}o[0].duration||o.shift()}}return s},me=class extends It{constructor(t,s,r,i,n=!1,o=0,l){super(s,r,i),this._head,this._tail,++Ir;let a=Pe(t),c=a.length,u=s.keyframes,d=u?je(oi(u,s),s):s,{id:f,delay:h,duration:g,ease:_,playbackEase:b,modifier:T,composition:C,onRender:V}=d,P=r?r.defaults:y.defaults,I=z(_,P.ease),N=z(b,P.playbackEase),K=N?ae(N):null,wt=!p(I.ease),Et=wt?I.ease:z(_,K?"linear":P.ease),Z=wt?I.settlingDuration:z(g,P.duration),st=z(h,P.delay),J=T||P.modifier,Tt=p(C)&&c>=Bt?G.none:p(C)?P.composition:C,v=this._offset+(r?r._offset:0);wt&&(I.parent=this);let Y=NaN,j=NaN,Q=0,rt=0;for(let m=0;m<c;m++){let L=a[m],lt=o||m,St=l||a,le=NaN,Zt=NaN;for(let Nt in d)if(Ve(Nt)){let O=Me(L,Nt),Ot=ts(L,Nt),Rt=Re(Nt,L,O),M=d[Nt],At=Xt(M);if(n&&!At&&(De[0]=M,De[1]=M,M=De),At){let H=M.length,tt=!Gt(M[0]);H===2&&tt?(cs.to=M,ls[0]=cs,he=ls):H>2&&tt?(he=[],M.forEach((dt,ct)=>{ct?ct===1?(De[1]=dt,he.push(De)):he.push(dt):De[0]=dt})):he=M}else ls[0]=M,he=ls;let Ct=null,A=null,W=NaN,yt=0,bt=0;for(let H=he.length;bt<H;bt++){let tt=he[bt];Gt(tt)?se=tt:(cs.to=tt,se=cs),os.func=null,as.func=null;let dt=jt(z(se.composition,Tt),L,lt,St,null,null),ct=mt(dt)?dt:G[dt];!Ct&&ct!==G.none&&(Ct=Xe(L,Rt));let Ft=Ct?Ct._tail:null,ot=r&&Ft&&Ft.parent.parent===r?Ft:A,ft=jt(se.to,L,lt,St,os,ot),D;Gt(ft)&&!p(ft.to)?(se=ft,D=ft.to):D=ft;let q=jt(se.from,L,lt,St,as,ot),B=se.ease||Et,it=jt(B,L,lt,St,null,ot),U=gt(it)||pt(it)?it:B,xt=!p(U)&&!p(U.ease),at=xt?U.ease:U,ce=xt?U.settlingDuration:jt(z(se.duration,H>1?jt(Z,L,lt,St,null,ot)/H:Z),L,lt,St,null,ot),Yt=jt(z(se.delay,bt?0:st),L,lt,St,null,ot),ve=se.modifier||J,pe=!p(q),Fe=!p(D),Ie=Xt(D),Xr=Ie||pe&&Fe,Wr=A?yt:0,_s=A?yt+Yt:Yt,Ts=S(v+_s,12),Hr=S(v+Wr,12);!rt&&(pe||Ie)&&(rt=1);let Lt=A;if(ct!==G.none){let $=Ct._head;for(;$&&$._absoluteStartTime<=Ts;)if($._isOverridden||(Lt=$),$=$._nextRep,$&&$._absoluteStartTime>=Ts)for(;$;)ze($),$=$._nextRep}if(Xr){vt(Ie?jt(D[0],L,lt,St,as,ot):q,x),vt(Ie?jt(D[1],L,lt,St,os,ot):D,R);let $=Qt(L,Rt,O,Ne);x.t===w.NUMBER&&(Lt?Lt._valueType===w.UNIT&&(x.t=w.UNIT,x.u=Lt._unit):(vt($,nt),nt.t===w.UNIT&&(x.t=w.UNIT,x.u=nt.u)))}else Fe?vt(D,R):A?Ns(A,R):vt(r&&Lt&&Lt.parent.parent===r?Lt._value:Qt(L,Rt,O,Ne),R),pe?vt(q,x):A?Ns(A,x):vt(r&&Lt&&Lt.parent.parent===r?Lt._value:Qt(L,Rt,O,Ne),x);if(x.o&&(x.n=te(Lt?Lt._toNumber:vt(Qt(L,Rt,O,Ne),nt).n,x.n,x.o)),R.o&&(R.n=te(x.n,R.n,R.o)),x.t!==R.t){if(x.t===w.COMPLEX||R.t===w.COMPLEX){let $=x.t===w.COMPLEX?x:R,Dt=x.t===w.COMPLEX?R:x;Dt.t=w.COMPLEX,Dt.s=ut($.s),Dt.d=$.d.map(()=>Dt.n)}else if(x.t===w.UNIT||R.t===w.UNIT){let $=x.t===w.UNIT?x:R,Dt=x.t===w.UNIT?R:x;Dt.t=w.UNIT,Dt.u=$.u}else if(x.t===w.COLOR||R.t===w.COLOR){let $=x.t===w.COLOR?x:R,Dt=x.t===w.COLOR?R:x;Dt.t=w.COLOR,Dt.d=$.d.map(()=>0)}}if(x.u!==R.u){let $=R.u?x:R;$=be(L,$,R.u?R.u:x.u,!1)}if(R.d&&x.d&&R.d.length!==x.d.length){let $=x.d.length>R.d.length?x:R,Dt=$===x?R:x;Dt.d=$.d.map((pi,js)=>p(Dt.d[js])?0:Dt.d[js]),Dt.s=ut($.s)}let ys=S(+ce||E,12),Js=Ne[Rt];Kt(Js)||(Ne[Rt]=null);let Yr=Ot?Ot.set:null;yt=S(_s+ys,12);let Ye=x.d,Gs=R.d,Ks=R.s,$t={parent:this,id:ni++,property:Rt,target:L,_value:null,_toFunc:os.func,_fromFunc:as.func,_ease:ae(at),_fromNumbers:Ye?ut(Ye):ke,_toNumbers:Gs?ut(Gs):ke,_strings:Ks?ut(Ks):ke,_fromNumber:x.n,_toNumber:R.n,_numbers:Ye?ut(Ye):ke,_number:x.n,_unit:R.u,_modifier:ve,_currentTime:0,_startTime:_s,_delay:+Yt,_updateDuration:ys,_changeDuration:ys,_absoluteStartTime:Ts,_absoluteUpdateStartTime:Hr,_absoluteEndTime:S(v+yt,12),_hasFromValue:pe||Ie?1:0,_tweenType:O,_setter:Yr,_valueType:R.t,_composition:ct,_isOverlapped:0,_isOverridden:0,_renderTransforms:0,_inlineValue:Js,_prevRep:null,_nextRep:null,_prevAdd:null,_nextAdd:null,_prev:null,_next:null};ct!==G.none&&is($t,Ct);let bs=$t._valueType;if(bs===w.COMPLEX)$t._value=ss($t,1,-1);else if(bs===w.UNIT)$t._value=`${ve($t._toNumber)}${$t._unit}`;else if(bs===w.COLOR){let $=R.d;$t._value=`rgba(${S($[0],0)},${S($[1],0)},${S($[2],0)},${$[3]})`}else $t._value=ve($t._toNumber);isNaN(W)&&(W=$t._startTime),A=$t,Q++,Vt(this,$t)}(isNaN(j)||W<j)&&(j=W),(isNaN(Y)||yt>Y)&&(Y=yt),O===X.TRANSFORM&&(le=Q-bt,Zt=Q)}if(!isNaN(le)){let Nt=0;F(this,O=>{Nt>=le&&Nt<Zt&&(O._renderTransforms=1,O._composition===G.blend&&F(oe.animation,Ot=>{Ot.id===O.id&&(Ot._renderTransforms=1)})),Nt++})}}c||console.warn("No target found. Make sure the element you're trying to animate is accessible before creating your animation."),j?(F(this,m=>{m._startTime-m._delay||(m._delay-=j),m._startTime-=j}),Y-=j):j=0,Y||(Y=E,this.iterationCount=0),this.targets=a,this.id=p(f)?Ir:f,this.duration=Y===E?E:ye((Y+this._loopDelay)*this.iterationCount-this._loopDelay)||E,this.onRender=V||P.onRender,this._ease=K,this._delay=j,this.iterationDuration=Y,!this._autoplay&&rt&&this.onRender(this)}stretch(t){let s=this.duration;if(s===ne(t))return this;let r=t/s;return F(this,i=>{i._updateDuration=ne(i._updateDuration*r),i._changeDuration=ne(i._changeDuration*r),i._currentTime*=r,i._delay*=r,i._startTime*=r,i._absoluteStartTime*=r,i._absoluteUpdateStartTime*=r,i._absoluteEndTime*=r}),super.stretch(t)}refresh(){return F(this,t=>{let s=t._toFunc,r=t._fromFunc;(s||r)&&(r?(vt(r(),x),x.u!==t._unit&&t.target[Ut]&&be(t.target,x,t._unit,!0),t._fromNumbers=ut(x.d),t._fromNumber=x.n):s&&(vt(Qt(t.target,t.property,t._tweenType),nt),t._fromNumbers=ut(nt.d),t._fromNumber=nt.n),s&&(vt(s(),R),t._toNumbers=ut(R.d),t._strings=ut(R.s),t._toNumber=R.o?te(t._fromNumber,R.n,R.o):R.n))}),this.duration===E&&this.restart(),this}revert(){return super.revert(),Be(this)}then(t){return super.then(t)}},Ls=(e,t)=>y.editor?y.editor.addAnimation(e,t):new me(e,t,null,0,!1).init();var ai=(e,t)=>{if(kt(t,"<")){let s=t[1]==="<",r=e._tail,i=r?r._offset+r._delay:0;return s?i:i+r.duration}},xe=(e,t)=>{let s=e.iterationDuration;if(s===E&&(s=0),p(t))return s;if(mt(+t))return+t;let r=t,i=e?e.labels:null,n=!Kt(i),o=ai(e,r),l=!p(o),a=Ge.exec(r);if(a){let c=a[0],u=r.split(c),d=n&&u[0]?i[u[0]]:s,f=l?o:n?d:s,h=+u[1];return te(f,h,c[0])}else return l?o:n?p(i[r])?s:i[r]:s};function li(e){return ye((e.iterationDuration+e._loopDelay)*e.iterationCount-e._loopDelay)||E}function Ms(e,t,s,r,i,n){let l=mt(e.duration)&&e.duration<=E?s-E:s;t.composition&&ee(t,l,1,1,ht.AUTO);let a=r?new me(r,e,t,l,!1,i,n):new It(e,t,l);return t.composition&&a.init(!0),Vt(t,a),F(t,c=>{let d=c._offset+c._delay+c.duration;d>t.iterationDuration&&(t.iterationDuration=d)}),t.duration=li(t),t}var Or=0,us=class extends It{constructor(t={}){super(t,null,0),++Or,this.id=p(t.id)?Or:t.id,this.duration=0,this.labels={};let s=t.defaults,r=y.defaults;this.defaults=s?je(s,r):r,this.composition=z(t.composition,!0),this.onRender=t.onRender||r.onRender;let i=z(t.playbackEase,r.playbackEase);this._ease=i?ae(i):null,this.iterationDuration=0}add(t,s,r){let i=Gt(s),n=Gt(t);if(i||n){if(this._hasChildren=!0,i){let o=s,l=y.editor&&y.editor.addTimelineChild,a=r&&r.type==="Stagger"&&y.editor,c=gt(r)?r:null;if(c||a){let u=Wt(t),d=this.duration,f=this.iterationDuration,h=o.id,g=0,_=u.length,b=l?l(t,o,this.id,r,_):null,T=c||y.editor.resolveStagger(r.defaultValue);u.forEach(C=>{let V={...b||o};this.duration=d,this.iterationDuration=f,p(h)||(V.id=h+"-"+g);let P=xe(this,T(C,g,u,null,this));Ms(V,this,P,C,g,u),g++})}else{let u=l?l(t,o,this.id,r):o,d=r&&r.type?r.defaultValue:r;Ms(u,this,xe(this,d),t)}}else Ms(t,this,xe(this,s));return this.composition&&this.init(!0),this}}sync(t,s){if(p(t)||t&&p(t.pause))return this;t.pause();let r=+(t.effect?t.effect.getTiming().duration:t.duration);!p(t)&&!p(t.persist)&&(t.persist=!0);let i=y.editor,n=i&&i.addTimelineChild;i&&i.addTimelineSync&&(s=i.addTimelineSync(t,s,this.id),i.addTimelineChild=null);let o=this.add(t,{currentTime:[0,r],duration:r,delay:0,ease:"linear",playbackEase:"linear"},s);return i&&(i.addTimelineChild=n),o}set(t,s,r){return p(s)?this:(s.duration=E,s.composition=G.replace,this.add(t,s,r))}call(t,s){return p(t)||t&&!gt(t)?this:(y.editor&&y.editor.addTimelineCall&&(s=y.editor.addTimelineCall(t,s,this.id)),this.add({duration:0,delay:0,onComplete:()=>t(this)},s))}label(t,s){return p(t)||t&&!pt(t)?this:(y.editor&&y.editor.addTimelineLabel&&(s=y.editor.addTimelineLabel(t,s,this.id)),this.labels[t]=xe(this,s),this)}remove(t,s){return Is(Wt(t),this,s),this}stretch(t){let s=this.duration;if(s===ne(t))return this;let r=t/s,i=this.labels;F(this,n=>n.stretch(n.duration*r));for(let n in i)i[n]*=r;return super.stretch(t)}refresh(){return F(this,t=>{t.refresh&&t.refresh()}),this}revert(){return super.revert(),F(this,t=>t.revert,!0),Be(this)}then(t){return super.then(t)}},Us=e=>y.editor?y.editor.addTimeline(e):new us(e).init();function Bs(e,t,s){let r=Pe(e);if(!r.length)return;let[i]=r,n=Me(i,t),o=Re(t,i,n),l=Qt(i,o);if(p(s))return l;if(vt(l,nt),nt.t===w.NUMBER||nt.t===w.UNIT){if(s===!1)return nt.n;{let a=be(i,nt,s,!1);return`${S(a.n,y.precision)}${a.u}`}}}var zs=(e,t)=>{if(!p(t))return y.editor&&y.editor.addSet?y.editor.addSet(e,t):(t.duration=E,t.composition=z(t.composition,G.none),new me(e,t,null,0,!0).resume())};var $r=(e=k)=>new It({duration:1*y.timeScale,onComplete:e},null,0).resume();var ci=()=>{let e=et.createElement("div");et.body.appendChild(e),e.style.height="100lvh";let t=e.offsetHeight;return et.body.removeChild(e),t},ds=(e,t)=>e&&gt(e)?e(t):e,hs=new Map,Xs=class{constructor(t){this.element=t,this.useWin=this.element===et.body,this.winWidth=0,this.winHeight=0,this.width=0,this.height=0,this.left=0,this.top=0,this.scale=1,this.zIndex=0,this.scrollX=0,this.scrollY=0,this.prevScrollX=0,this.prevScrollY=0,this.scrollWidth=0,this.scrollHeight=0,this.velocity=0,this.backwardX=!1,this.backwardY=!1,this.scrollTicker=new It({autoplay:!1,onBegin:()=>this.dataTimer.resume(),onUpdate:()=>{let s=this.backwardX||this.backwardY;F(this,r=>r.handleScroll(),s)},onComplete:()=>this.dataTimer.pause()}).init(),this.dataTimer=new It({autoplay:!1,frameRate:30,onUpdate:s=>{let r=s.deltaTime,i=this.prevScrollX,n=this.prevScrollY,o=this.scrollX,l=this.scrollY,a=i-o,c=n-l;this.prevScrollX=o,this.prevScrollY=l,a&&(this.backwardX=i>o),c&&(this.backwardY=n>l),this.velocity=S(r>0?Math.sqrt(a*a+c*c)/r:0,5)}}).init(),this.resizeTicker=new It({autoplay:!1,duration:250*y.timeScale,onComplete:()=>{this.updateWindowBounds(),this.refreshScrollObservers(),this.handleScroll()}}).init(),this.wakeTicker=new It({autoplay:!1,duration:500*y.timeScale,onBegin:()=>{this.scrollTicker.resume()},onComplete:()=>{this.scrollTicker.pause()}}).init(),this._head=null,this._tail=null,this.updateScrollCoords(),this.updateWindowBounds(),this.updateBounds(),this.refreshScrollObservers(),this.handleScroll(),this.resizeObserver=new ResizeObserver(()=>this.resizeTicker.restart()),this.resizeObserver.observe(this.element),(this.useWin?Jt:this.element).addEventListener("scroll",this,!1)}updateScrollCoords(){let t=this.useWin,s=this.element;this.scrollX=S(t?Jt.scrollX:s.scrollLeft,0),this.scrollY=S(t?Jt.scrollY:s.scrollTop,0)}updateWindowBounds(){this.winWidth=Jt.innerWidth,this.winHeight=ci()}updateBounds(){let t=getComputedStyle(this.element),s=this.element;this.scrollWidth=s.scrollWidth+parseFloat(t.marginLeft)+parseFloat(t.marginRight),this.scrollHeight=s.scrollHeight+parseFloat(t.marginTop)+parseFloat(t.marginBottom),this.updateWindowBounds();let r,i;if(this.useWin)r=this.winWidth,i=this.winHeight;else{let n=s.getBoundingClientRect();r=s.clientWidth,i=s.clientHeight,this.top=n.top,this.left=n.left,this.scale=n.width?r/n.width:n.height?i/n.height:1}this.width=r,this.height=i}refreshScrollObservers(){F(this,t=>{t.ready&&t._debug&&t.removeDebug()}),this.updateBounds(),F(this,t=>{t.ready&&(t.refresh(),t.onResize(t),t._debug&&t.debug())})}refresh(){this.updateWindowBounds(),this.updateBounds(),this.refreshScrollObservers(),this.handleScroll()}handleScroll(){this.updateScrollCoords(),this.wakeTicker.restart()}handleEvent(t){t.type==="scroll"&&this.handleScroll()}revert(){this.scrollTicker.cancel(),this.dataTimer.cancel(),this.resizeTicker.cancel(),this.wakeTicker.cancel(),this.resizeObserver.disconnect(),(this.useWin?Jt:this.element).removeEventListener("scroll",this),hs.delete(this.element)}},ui=e=>{let t=e?Wt(e)[0]||et.body:et.body,s=hs.get(t);return s||(s=new Xs(t),hs.set(t,s)),s},He=(e,t,s,r,i)=>{let n=t==="min",o=t==="max",l=t==="top"||t==="left"||t==="start"||n?0:t==="bottom"||t==="right"||t==="end"||o?"100%":t==="center"?"50%":t,{n:a,u:c}=vt(l,nt),u=a;return c==="%"?u=a/100*s:c&&(u=be(e,nt,"px",!0).n),o&&r<0&&(u+=r),n&&i>0&&(u+=i),u},fs=(e,t,s,r,i)=>{let n;if(pt(t)){let o=Ge.exec(t);if(o){let l=o[0],a=l[0],c=t.split(l),u=c[0]==="min",d=c[0]==="max",f=He(e,c[0],s,r,i),h=He(e,c[1],s,r,i);if(u){let g=te(He(e,"min",s),h,a);n=g<f?f:g}else if(d){let g=te(He(e,"max",s),h,a);n=g>f?f:g}else n=te(f,h,a)}else n=He(e,t,s,r,i)}else n=t;return S(n,0)},kr=e=>{let t,s=e.targets;for(let r=0,i=s.length;r<i;r++){let n=s[r];if(n[Ut]){t=n;break}}return t},di=0,Vr=["#FF4B4B","#FF971B","#FFC730","#F9F640","#7AFF5A","#18FF74","#17E09B","#3CFFEC","#05DBE9","#33B3F1","#638CF9","#C563FE","#FF4FCF","#F93F8A"],ms=class{constructor(t={}){de.current&&de.current.register(this);let s=z(t.sync,"play pause"),r=s?ae(s):null,i=s&&(s==="linear"||s===Ht),n=s&&!(r===Ht&&!i),o=s&&(mt(s)||s===!0||i),l=s&&pt(s)&&!n&&!o,a=l?s.split(" ").map(u=>()=>{let d=this.linked;return d&&d[u]?d[u]():null}):null,c=l&&a.length>2;this.index=di++,this.id=p(t.id)?this.index:t.id,this.container=ui(t.container),this.target=null,this.linked=null,this.repeat=null,this.horizontal=null,this.enter=null,this.leave=null,this.sync=n||o||!!a,this.syncEase=n?r:null,this.syncSmooth=o?s===!0||i?1:s:null,this.onSyncEnter=a&&!c&&a[0]?a[0]:k,this.onSyncLeave=a&&!c&&a[1]?a[1]:k,this.onSyncEnterForward=a&&c&&a[0]?a[0]:k,this.onSyncLeaveForward=a&&c&&a[1]?a[1]:k,this.onSyncEnterBackward=a&&c&&a[2]?a[2]:k,this.onSyncLeaveBackward=a&&c&&a[3]?a[3]:k,this.onEnter=t.onEnter||k,this.onLeave=t.onLeave||k,this.onEnterForward=t.onEnterForward||k,this.onLeaveForward=t.onLeaveForward||k,this.onEnterBackward=t.onEnterBackward||k,this.onLeaveBackward=t.onLeaveBackward||k,this.onUpdate=t.onUpdate||k,this.onResize=t.onResize||k,this.onSyncComplete=t.onSyncComplete||k,this.reverted=!1,this.ready=!1,this.completed=!1,this.began=!1,this.isInView=!1,this.forceEnter=!1,this.hasEntered=!1,this.offset=0,this.offsetStart=0,this.offsetEnd=0,this.distance=0,this.prevProgress=0,this.thresholds=["start","end","end","start"],this.coords=[0,0,0,0],this.debugStyles=null,this.$debug=null,this._params=t,this._debug=z(t.debug,!1),this._next=null,this._prev=null,Vt(this.container,this),$r(()=>{if(!this.reverted){if(!this.target){let u=Wt(t.target)[0];this.target=u||et.body,this.refresh()}this._debug&&this.debug()}})}link(t){if(t&&(t.pause(),this.linked=t,!p(t)&&!p(t.persist)&&(t.persist=!0),!this._params.target)){let s;p(t.targets)?F(t,r=>{r.targets&&!s&&(s=kr(r))}):s=kr(t),this.target=s||et.body,this.refresh()}return this}get velocity(){return this.container.velocity}get backward(){return this.horizontal?this.container.backwardX:this.container.backwardY}get scroll(){return this.horizontal?this.container.scrollX:this.container.scrollY}get progress(){let t=(this.scroll-this.offsetStart)/this.distance;return t===1/0||isNaN(t)?0:S(Pt(t,0,1),6)}refresh(){this.ready=!0,this.reverted=!1;let t=this._params;return this.repeat=z(ds(t.repeat,this),!0),this.horizontal=z(ds(t.axis,this),"y")==="x",this.enter=z(ds(t.enter,this),"end start"),this.leave=z(ds(t.leave,this),"start end"),this.updateBounds(),this.handleScroll(),this}removeDebug(){return this.$debug&&(this.$debug.parentNode.removeChild(this.$debug),this.$debug=null),this.debugStyles&&(this.debugStyles.revert(),this.$debug=null),this}debug(){this.removeDebug();let t=this.container,s=this.horizontal,r=t.element.querySelector(":scope > .animejs-onscroll-debug"),i=et.createElement("div"),n=et.createElement("div"),o=et.createElement("div"),l=Vr[this.index%Vr.length],a=t.useWin,c=a?t.winWidth:t.width,u=a?t.winHeight:t.height,d=t.scrollWidth,f=t.scrollHeight,h=this.container.width>360?320:260,g=s?0:10,_=s?10:0,b=s?24:h/2,T=s?b:15,C=s?60:b,V=s?C:T,P=s?"repeat-x":"repeat-y",I=Z=>s?"0px "+Z+"px":Z+"px 2px",N=Z=>`linear-gradient(${s?90:0}deg, ${Z} 2px, transparent 1px)`,K=(Z,st,J,Tt,v)=>`position:${Z};left:${st}px;top:${J}px;width:${Tt}px;height:${v}px;`;i.style.cssText=`${K("absolute",g,_,s?d:h,s?h:f)}
      pointer-events: none;
      z-index: ${this.container.zIndex++};
      display: flex;
      flex-direction: ${s?"column":"row"};
      filter: drop-shadow(0px 1px 0px rgba(0,0,0,.75));
    `,n.style.cssText=`${K("sticky",0,0,s?c:b,s?b:u)}`,r||(n.style.cssText+=`background:
        ${N("#FFFF")}${I(b-10)} / 100px 100px ${P},
        ${N("#FFF8")}${I(b-10)} / 10px 10px ${P};
      `),o.style.cssText=`${K("relative",0,0,s?d:b,s?b:f)}`,r||(o.style.cssText+=`background:
        ${N("#FFFF")}${I(0)} / ${s?"100px 10px":"10px 100px"} ${P},
        ${N("#FFF8")}${I(0)} / ${s?"10px 0px":"0px 10px"} ${P};
      `);let wt=[" enter: "," leave: "];this.coords.forEach((Z,st)=>{let J=st>1,Tt=(J?0:this.offset)+Z,v=st%2,Y=Tt<V,j=Tt>(J?s?c:u:s?d:f)-V,Q=(J?v&&!Y:!v&&!Y)||j,rt=et.createElement("div"),m=et.createElement("div"),L=s?Q?"right":"left":Q?"bottom":"top",lt=Q?(s?C:T)+(J?s?-1:j?0:-2:s?-1:-2):s?1:0;m.innerHTML=`${this.id}${wt[v]}${this.thresholds[st]}`,rt.style.cssText=`${K("absolute",0,0,C,T)}
        display: flex;
        flex-direction: ${s?"column":"row"};
        justify-content: flex-${J?"start":"end"};
        align-items: flex-${Q?"end":"start"};
        border-${L}: 2px solid ${l};
      `,m.style.cssText=`
        overflow: hidden;
        max-width: ${h/2-10}px;
        height: ${T};
        margin-${s?Q?"right":"left":Q?"bottom":"top"}: -2px;
        padding: 1px;
        font-family: ui-monospace, monospace;
        font-size: 10px;
        letter-spacing: -.025em;
        line-height: 9px;
        font-weight: 600;
        text-align: ${s&&Q||!s&&!J?"right":"left"};
        white-space: pre;
        text-overflow: ellipsis;
        color: ${v?l:"rgba(0,0,0,.75)"};
        background-color: ${v?"rgba(0,0,0,.65)":l};
        border: 2px solid ${v?l:"transparent"};
        border-${s?Q?"top-left":"top-right":Q?"top-left":"bottom-left"}-radius: 5px;
        border-${s?Q?"bottom-left":"bottom-right":Q?"top-right":"bottom-right"}-radius: 5px;
      `,rt.appendChild(m);let St=Tt-lt+(s?1:0);rt.style[s?"left":"top"]=`${St}px`,(J?n:o).appendChild(rt)}),i.appendChild(n),i.appendChild(o),t.element.appendChild(i),r||i.classList.add("animejs-onscroll-debug"),this.$debug=i,Bs(t.element,"position")==="static"&&(this.debugStyles=zs(t.element,{position:"relative "}))}updateBounds(){this._debug&&this.removeDebug();let t,s=this.target,r=this.container,i=this.horizontal,n=this.linked,o,l=s;for(n&&(o=n.currentTime,n.seek(0,!0));l&&l!==r.element&&l!==et.body;){let v=Bs(l,"position")==="sticky"?zs(l,{position:"static"}):!1;l=l.parentElement,v&&(t||(t=[]),t.push(v))}let a=s.getBoundingClientRect(),c=r.scale,u=(i?a.left+r.scrollX-r.left:a.top+r.scrollY-r.top)*c,d=(i?a.width:a.height)*c,f=i?r.width:r.height,g=(i?r.scrollWidth:r.scrollHeight)-f,_=this.enter,b=this.leave,T="start",C="end",V="end",P="start";if(pt(_)){let v=_.split(" ");V=v[0],T=v.length>1?v[1]:T}else if(Gt(_)){let v=_;p(v.container)||(V=v.container),p(v.target)||(T=v.target)}else mt(_)&&(V=_);if(pt(b)){let v=b.split(" ");P=v[0],C=v.length>1?v[1]:C}else if(Gt(b)){let v=b;p(v.container)||(P=v.container),p(v.target)||(C=v.target)}else mt(b)&&(P=b);let I=fs(s,T,d),N=fs(s,C,d),K=I+u-f,wt=N+u-g,Et=fs(s,V,f,K,wt),Z=fs(s,P,f,K,wt),st=I+u-Et,J=N+u-Z,Tt=J-st;this.offset=u,this.offsetStart=st,this.offsetEnd=J,this.distance=Tt<=0?0:Tt,this.thresholds=[T,C,V,P],this.coords=[I,N,Et,Z],t&&t.forEach(v=>v.revert()),n&&n.seek(o,!0),this._debug&&this.debug()}handleScroll(){if(!this.ready)return;let t=this.linked,s=this.sync,r=this.syncEase,i=this.syncSmooth,n=t&&(r||i),o=this.horizontal,l=this.container,a=this.scroll,c=a<=this.offsetStart,u=a>=this.offsetEnd,d=!c&&!u,f=a===this.offsetStart||a===this.offsetEnd,h=!this.hasEntered&&f,g=this._debug&&this.$debug,_=!1,b=!1,T=this.progress;if(c&&this.began&&(this.began=!1),T>0&&!this.began&&(this.began=!0),n){let C=t.progress;if(i&&mt(i)){if(i<1){let P=C<T&&T===1?1e-4:C>T&&!T?-1e-4:0;T=S(ie(C,T,ie(.01,.2,i))+P,6)}}else r&&(T=r(T));_=T!==this.prevProgress,b=C===1,_&&!b&&i&&C&&l.wakeTicker.restart()}if(g){let C=o?l.scrollY:l.scrollX;g.style[o?"top":"left"]=C+10+"px"}(d&&!this.isInView||h&&!this.forceEnter&&!this.hasEntered)&&(d&&(this.isInView=!0),!this.forceEnter||!this.hasEntered?(g&&d&&(g.style.zIndex=`${this.container.zIndex++}`),this.onSyncEnter(this),this.onEnter(this),this.backward?(this.onSyncEnterBackward(this),this.onEnterBackward(this)):(this.onSyncEnterForward(this),this.onEnterForward(this)),this.hasEntered=!0,h&&(this.forceEnter=!0)):d&&(this.forceEnter=!1)),(d||!d&&this.isInView)&&(_=!0),_&&(n&&t.seek(t.duration*T),this.onUpdate(this)),!d&&this.isInView&&(this.isInView=!1,this.onSyncLeave(this),this.onLeave(this),this.backward?(this.onSyncLeaveBackward(this),this.onLeaveBackward(this)):(this.onSyncLeaveForward(this),this.onLeaveForward(this)),s&&!i&&(b=!0)),T>=1&&this.began&&!this.completed&&(s&&b||!s)&&(s&&this.onSyncComplete(this),this.completed=!0,(!this.repeat&&!t||!this.repeat&&t&&t.completed)&&this.revert()),T<1&&this.completed&&(this.completed=!1),this.prevProgress=T}revert(){if(this.reverted)return;let t=this.container;return qt(t,this),t._head||t.revert(),this._debug&&this.removeDebug(),this.reverted=!0,this.ready=!1,this}},Ws=(e={})=>new ms(e);var Hs=(e=0,t=1,s=0)=>{let r=10**s;return Math.floor((Math.random()*(t-e+1/r)+e)*r)/r},fi=0,Lr=(e,t=0,s=1,r=0)=>{let i=e===void 0?fi++:e;return(n=t,o=s,l=r)=>{i+=1831565813,i=Math.imul(i^i>>>15,i|1),i^=i+Math.imul(i^i>>>7,i|61);let a=10**l;return Math.floor((((i^i>>>14)>>>0)/4294967296*(o-n+1/a)+n)*a)/a}};var Mr=(e,t=Hs)=>{let s=e.length,r,i;for(;s;)i=t(0,--s),r=e[s],e[s]=e[i],e[i]=r;return e};var Ys=(e,t={})=>{let s=[],r=0,i,n=null,o=t.from,l=t.reversed,a=t.ease,c=!p(a),d=c&&!p(a.ease)?a.ease:c?ae(a):null,f=t.grid,h=f===!0,g=t.axis,_=t.total,b=p(o)||o===0||o==="first",T=o==="center",C=o==="last",V=o==="random",P=Xt(o),I=Xt(e),N=t.use,K=I?Ke(e[0]):Ke(e),wt=I?Ke(e[1]):0,Et=Je.exec((I?e[1]:e)+zt),Z=t.start||0+(I?K:0),st=t.seed,Tt=!p(st)&&st!==!1?Lr(st===!0?0:st):Hs,v=t.jitter,Y=!p(v),j=Xt(v),Q=j?v[0]:v||0,rt=j?v[1]:v||0,m=b?0:mt(o)?o:0;return(L,lt,St,le,Zt)=>{let[Nt]=Pe(L),O=p(_)?St.length:_,Ot=p(N)?!1:gt(N)?N(Nt,lt,O):Qt(Nt,N),Rt=mt(Ot)||pt(Ot)&&mt(+Ot)?+Ot:lt,M=Rt>=0&&Rt<O?Rt:lt;if(T&&(m=(O-1)/2),C&&(m=O-1),!s.length){if(h){let A=!0,W=!1,yt=1/0,bt=1/0,H=1/0,tt=-1/0,dt=-1/0,ct=-1/0,Ft=[],ot=[],ft=[];for(let D=0;D<O;D++){let q=St[D],B=0,it=0,U=0,xt=!1;if(q&&gt(q.getBoundingClientRect)){let at=q.getBoundingClientRect();B=at.left+at.width/2,it=at.top+at.height/2,xt=!0}else{let at=q;at&&mt(at.x)&&mt(at.y)&&(B=at.x,it=at.y,mt(at.z)&&(U=at.z,W=!0),xt=!0)}if(!xt){A=!1;break}Ft.push(B),ot.push(it),ft.push(U),B<yt&&(yt=B),it<bt&&(bt=it),U<H&&(H=U),B>tt&&(tt=B),it>dt&&(dt=it),U>ct&&(ct=U)}if(A){let D=Ft[0],q=ot[0],B=ft[0];P?(D=yt+o[0]*(tt-yt),q=bt+o[1]*(dt-bt),B=W?H+(o.length>=3?o[2]:.5)*(ct-H):0):T?(D=(yt+tt)/2,q=(bt+dt)/2,B=(H+ct)/2):C?(D=Ft[O-1],q=ot[O-1],B=ft[O-1]):mt(o)&&(D=Ft[o],q=ot[o],B=ft[o]);for(let U=0;U<O;U++){let xt=D-Ft[U],at=q-ot[U],ce=B-ft[U],Yt=fe(xt*xt+at*at+(W?ce*ce:0));g==="x"&&(Yt=-xt),g==="y"&&(Yt=-at),g==="z"&&(Yt=-ce),s.push(Yt)}let it=1/0;for(let U=0;U<O;U++){let xt=Le(s[U]);xt>0&&xt<it&&(it=xt)}if(it>0&&it<1/0)for(let U=0;U<O;U++)s[U]=s[U]/it}else for(let D=0;D<O;D++)s.push(Le(m-D))}else for(let A=0;A<O;A++)if(!f)s.push(Le(m-A));else{let W=f.length,yt=f[0]*f[1],bt,H,tt;P?(bt=o[0]*(f[0]-1),H=o[1]*(f[1]-1),tt=W===3?(o.length>=3?o[2]:.5)*(f[2]-1):0):T?(bt=(f[0]-1)/2,H=(f[1]-1)/2,tt=W===3?(f[2]-1)/2:0):(bt=m%f[0],H=_e(m/f[0])%f[1],tt=W===3?_e(m/yt):0);let dt=A%f[0],ct=_e(A/f[0])%f[1],Ft=W===3?_e(A/yt):0,ot=bt-dt,ft=H-ct,D=tt-Ft,q=fe(ot*ot+ft*ft+(W===3?D*D:0));g==="x"&&(q=-ot),g==="y"&&(q=-ft),g==="z"&&(q=-D),s.push(q)}r=s[0];for(let A=1;A<O;A++)s[A]>r&&(r=s[A]);if(d||l)for(let A=0;A<O;A++){let W=s[A];d&&(W=d(W/r)*r),l&&(W=g?-W:Le(r-W)),s[A]=W}if(Y){n=new Array(O);for(let A=0;A<O;A++)n[A]=Tt(-1,1,4)}V&&(s=Mr(s,Tt))}let At=I?(wt-K)/r:K;p(i)&&(i=Zt?xe(Zt,p(t.start)?Zt.iterationDuration:Z):Z);let Ct=i+(At*S(s[M],2)||0);if(Y){let A=r?s[M]/r:0,W=Q+(rt-Q)*A;Ct=Ct+n[M]*W}return t.modifier&&(Ct=t.modifier(Ct)),Et&&(Ct=`${Ct}${Et[2]}`),Ct}};var gs={};Zr(gs,{createDrawable:()=>Br,createMotionPath:()=>Ur,morphTo:()=>zr});var ps=e=>{let s=Wt(e)[0];return!s||!Ee(s)?console.warn(`${e} is not a valid SVGGeometryElement`):s};var qs=(e,t,s,r,i)=>{let n=s+r,o=i?Math.max(0,Math.min(n,t)):(n%t+t)%t;return e.getPointAtLength(o)},Zs=(e,t,s=0)=>r=>{let i=+e.getTotalLength(),n=r[Se],o=e.getCTM(),l=s===0;return{from:0,to:i,modifier:a=>{let c=s*i,u=a+c;if(t==="a"){let d=qs(e,i,u,-1,l),f=qs(e,i,u,1,l);return gr(f.y-d.y,f.x-d.x)*180/Te}else{let d=qs(e,i,u,0,l);return t==="x"?n||!o?d.x:d.x*o.a+d.y*o.c+o.e:n||!o?d.y:d.x*o.b+d.y*o.d+o.f}}}},Ur=(e,t=0)=>{let s=ps(e);if(s)return{translateX:Zs(s,"x",t),translateY:Zs(s,"y",t),rotate:Zs(s,"a",t)}};var hi=e=>{let t=1;if(e&&e.getCTM){let s=e.getCTM();if(s){let r=fe(s.a*s.a+s.b*s.b),i=fe(s.c*s.c+s.d*s.d);t=(r+i)/2}}return t},mi=(e,t,s)=>{let r=Bt,i=getComputedStyle(e),n=i.strokeLinecap,o=i.vectorEffect==="non-scaling-stroke"?e:null,l=n,a=new Proxy(e,{get(c,u){let d=c[u];return u===qe?c:u==="setAttribute"?(...f)=>{if(f[0]==="draw"){let g=f[1].split(" "),_=+g[0],b=+g[1],T=hi(o),C=_*-r*T,V=b*r*T+C,P=r*T+(_===0&&b===1||_===1&&b===0?0:10*T)-V;if(n!=="butt"){let I=_===b?"butt":n;l!==I&&(c.style.strokeLinecap=`${I}`,l=I)}c.setAttribute("stroke-dashoffset",`${C}`),c.setAttribute("stroke-dasharray",`${V} ${P}`)}return Reflect.apply(d,c,f)}:gt(d)?(...f)=>Reflect.apply(d,c,f):d}});return e.getAttribute("pathLength")!==`${r}`&&(e.setAttribute("pathLength",`${r}`),a.setAttribute("draw",`${t} ${s}`)),a},Br=(e,t=0,s=0)=>Wt(e).map(i=>mi(i,t,s));var zr=(e,t=.33)=>(s,r,i,n)=>{if(!(s.tagName||"").toLowerCase().match(/^(path|polygon|polyline)$/))throw new Error(`Can't morph a <${s.tagName}> SVG element. Use <path>, <polygon> or <polyline>.`);let l=ps(e);if(!l)throw new Error("Can't morph to an invalid target. 'path2' must resolve to an existing <path>, <polygon> or <polyline> SVG element.");if(!(l.tagName||"").toLowerCase().match(/^(path|polygon|polyline)$/))throw new Error(`Can't morph a <${l.tagName}> SVG element. Use <path>, <polygon> or <polyline>.`);let c=s.tagName==="path",u=c?" ":",",d=n?n._value:null;d&&s.setAttribute(c?"d":"points",d);let f="",h="";if(!t)f=s.getAttribute(c?"d":"points"),h=l.getAttribute(c?"d":"points");else{let g=s.getTotalLength(),_=l.getTotalLength(),b=Math.max(Math.ceil(g*t),Math.ceil(_*t));for(let T=0;T<b;T++){let C=T/(b-1),V=s.getPointAtLength(g*C),P=l.getPointAtLength(_*C),I=c?T===0?"M":"L":"";f+=I+S(V.x,3)+u+V.y+" ",h+=I+S(P.x,3)+u+P.y+" "}}return[f,h]};window.filoAnime={animate:Ls,svg:gs,onScroll:Ws,stagger:Ys,createTimeline:Us};})();
/*! Bundled license information:

animejs/dist/modules/core/consts.js:
animejs/dist/modules/core/globals.js:
animejs/dist/modules/core/helpers.js:
animejs/dist/modules/core/transforms.js:
animejs/dist/modules/core/colors.js:
animejs/dist/modules/core/values.js:
animejs/dist/modules/core/render.js:
animejs/dist/modules/core/styles.js:
animejs/dist/modules/core/clock.js:
animejs/dist/modules/core/targets.js:
animejs/dist/modules/core/units.js:
  (**
   * Anime.js - core - ESM
   * @version v4.5.0
   * @license MIT
   * @copyright 2026 - Julian Garnier
   *)

animejs/dist/modules/adapters/registry.js:
  (**
   * Anime.js - adapters - ESM
   * @version v4.5.0
   * @license MIT
   * @copyright 2026 - Julian Garnier
   *)

animejs/dist/modules/animation/additive.js:
animejs/dist/modules/animation/composition.js:
animejs/dist/modules/animation/animation.js:
  (**
   * Anime.js - animation - ESM
   * @version v4.5.0
   * @license MIT
   * @copyright 2026 - Julian Garnier
   *)

animejs/dist/modules/engine/engine.js:
  (**
   * Anime.js - engine - ESM
   * @version v4.5.0
   * @license MIT
   * @copyright 2026 - Julian Garnier
   *)

animejs/dist/modules/timer/timer.js:
  (**
   * Anime.js - timer - ESM
   * @version v4.5.0
   * @license MIT
   * @copyright 2026 - Julian Garnier
   *)

animejs/dist/modules/easings/none.js:
animejs/dist/modules/easings/eases/parser.js:
  (**
   * Anime.js - easings - ESM
   * @version v4.5.0
   * @license MIT
   * @copyright 2026 - Julian Garnier
   *)

animejs/dist/modules/timeline/position.js:
animejs/dist/modules/timeline/timeline.js:
  (**
   * Anime.js - timeline - ESM
   * @version v4.5.0
   * @license MIT
   * @copyright 2026 - Julian Garnier
   *)

animejs/dist/modules/utils/target.js:
animejs/dist/modules/utils/time.js:
animejs/dist/modules/utils/random.js:
animejs/dist/modules/utils/stagger.js:
  (**
   * Anime.js - utils - ESM
   * @version v4.5.0
   * @license MIT
   * @copyright 2026 - Julian Garnier
   *)

animejs/dist/modules/events/scroll.js:
  (**
   * Anime.js - events - ESM
   * @version v4.5.0
   * @license MIT
   * @copyright 2026 - Julian Garnier
   *)

animejs/dist/modules/svg/helpers.js:
animejs/dist/modules/svg/motionpath.js:
animejs/dist/modules/svg/drawable.js:
animejs/dist/modules/svg/morphto.js:
animejs/dist/modules/svg/index.js:
  (**
   * Anime.js - svg - ESM
   * @version v4.5.0
   * @license MIT
   * @copyright 2026 - Julian Garnier
   *)

animejs/dist/modules/index.js:
  (**
   * Anime.js - ESM
   * @version v4.5.0
   * @license MIT
   * @copyright 2026 - Julian Garnier
   *)
*/
</script>
<script>
(function () {
  var sec = document.getElementById('piazza'); if (!sec || !window.filoAnime) return;
  if (window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  var A = window.filoAnime;
  var paths = [].slice.call(sec.querySelectorAll('[data-pc-thread] path'));
  var knot = sec.querySelector('.pc-knot-p'), core = sec.querySelector('.pc-knot-c'), line = sec.querySelector('.pc-line'), u = sec.querySelector('.pc-u');
  sec.classList.add('pc-anim');
  var tl = A.createTimeline({ autoplay: A.onScroll({ target: sec, enter: 'bottom top', leave: 'center center', sync: .4 }) });
  paths.forEach(function (p) { tl.add(A.svg.createDrawable(p), { draw: ['0 0', '0 1'], ease: 'inOutSine', duration: 1000 }, 0); });
  tl.add(A.svg.createDrawable(knot), { draw: ['0 0', '0 1'], ease: 'inOutSine', duration: 380 }, 880)
    .add(core, { scale: [0, 1.35], ease: 'outQuad', duration: 90 }, 1180)
    .add(core, { scale: [1.35, 1], ease: 'outBack(2.5)', duration: 160 }, 1270)
    .add(line, { opacity: [0, 1], translateY: [14, 0], ease: 'outQuad', duration: 260 }, 1250)
    .add(u, { backgroundSize: ['0% 3px', '100% 3px'], ease: 'inOutSine', duration: 360 }, 1440);
})();
</script>
<script>
(function () {
  var d = [].slice.call(document.querySelectorAll('#piazza .pc-dis')); if (!d.length || !('IntersectionObserver' in window)) return;
  if (window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  d.forEach(function (s) { s.classList.add('wait'); });
  var affiancati = d[1] && Math.abs(d[0].getBoundingClientRect().top - d[1].getBoundingClientRect().top) < 40;
  if (!affiancati && d[1]) d[1].classList.add('solo');
  var io = new IntersectionObserver(function (es) {
    es.forEach(function (e) { if (!e.isIntersecting) return; (affiancati ? d : [e.target]).forEach(function (s) { s.classList.add('on'); io.unobserve(s); }); });
  }, { threshold: .4 });
  d.forEach(function (s) { io.observe(s); });
})();
</script>
<script>
(function () {
  var sec = document.getElementById('perche'); if (!sec || !window.filoAnime) return;
  if (window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  var A = window.filoAnime, svgEl = sec.querySelector('.pr-svg'), path = sec.querySelector('.pr-path');
  var fig = sec.querySelector('.pr-fig'), lis = [].slice.call(sec.querySelectorAll('.pr-list > li'));
  var tl = null;
  function rel(el) { var r = el.getBoundingClientRect(), w = sec.getBoundingClientRect(); return { x: r.left - w.left, y: r.top - w.top, w: r.width, h: r.height }; }
  function build() {
    var W = sec.clientWidth, H = sec.offsetHeight;
    svgEl.setAttribute('viewBox', '0 0 ' + W + ' ' + H); svgEl.setAttribute('width', W); svgEl.setAttribute('height', H);
    var f = rel(fig), l0 = rel(lis[0]), lN = rel(lis[lis.length - 1]);
    var cx = f.x + f.w / 2, lx = l0.x - (W < 700 ? 10 : 24);
    var d = 'M ' + cx + ' 0 L ' + cx + ' ' + (f.y + 6);
    if (l0.y > f.y + f.h) { d += ' M ' + lx + ' ' + (f.y + f.h * .7) + ' L ' + lx + ' ' + l0.y; }
    else { var my = f.y + f.h * .55; d += ' M ' + (f.x + f.w) + ' ' + my + ' C ' + (f.x + f.w + 50) + ' ' + my + ', ' + lx + ' ' + (l0.y - 50) + ', ' + lx + ' ' + l0.y; }
    d += ' L ' + lx + ' ' + (lN.y + lN.h);
    path.setAttribute('d', d);
    return lx;
  }
  function start() {
    var lx = build();
    sec.querySelectorAll('.pr-knot').forEach(function (k) { k.remove(); });
    lis.forEach(function (li) { var k = document.createElement('span'); k.className = 'pr-knot'; var r = rel(li); k.style.left = (lx - 4) + 'px'; k.style.top = (r.y + 26) + 'px'; sec.appendChild(k); });
    var knots = [].slice.call(sec.querySelectorAll('.pr-knot'));
    if (tl) tl.revert();
    sec.classList.add('pr-anim');
    tl = A.createTimeline({ autoplay: A.onScroll({ target: sec, enter: 'bottom top', leave: 'center center', sync: .4 }) });
    tl.add(A.svg.createDrawable(path), { draw: ['0 0', '0 1'], ease: 'linear', duration: 1000 }, 0)
      .add(sec.querySelectorAll('.pr-in'), { opacity: [0, 1], translateY: [16, 0], ease: 'outQuad', duration: 260, delay: A.stagger(80) }, 0)
      .add(fig, { opacity: [0, 1], translateY: [-60, 0], rotate: [-7, 1.2], ease: 'outBack(1.4)', duration: 360 }, 120);
    lis.forEach(function (li, i) {
      var t = 560 + i * 150;
      tl.add(knots[i], { scale: [0, 1], ease: 'outBack(2)', duration: 120 }, t)
        .add(li, { opacity: [0, 1], translateX: [-14, 0], ease: 'outQuad', duration: 220 }, t);
    });
    tl.add(sec.querySelectorAll('.pr-end'), { opacity: [0, 1], translateY: [12, 0], ease: 'outQuad', duration: 200, delay: A.stagger(80) }, 1000);
  }
  var t; window.addEventListener('resize', function () { clearTimeout(t); t = setTimeout(start, 200); });
  if (document.readyState === 'complete') start(); else window.addEventListener('load', start);
})();
</script>
<script>
(function () {
  if (!window.filoAnime) return;
  if (window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  var A = window.filoAnime, NS = 'http://www.w3.org/2000/svg';
  function rel(el, base) { var r = el.getBoundingClientRect(), b = base.getBoundingClientRect(); return { x: r.left - b.left + (base.scrollLeft || 0), y: r.top - b.top, w: r.width, h: r.height }; }
  function layer(host) {
    var old = host.querySelector(':scope > .fl-svg'); if (old) old.remove();
    var sv = document.createElementNS(NS, 'svg'); sv.setAttribute('class', 'fl-svg'); sv.setAttribute('aria-hidden', 'true');
    var w = host.scrollWidth, h = host.scrollHeight; sv.setAttribute('width', w); sv.setAttribute('height', h); sv.setAttribute('viewBox', '0 0 ' + w + ' ' + h);
    host.insertBefore(sv, host.firstChild); return sv;
  }
  function line(sv, d) { var p = document.createElementNS(NS, 'path'); p.setAttribute('d', d); p.setAttribute('class', 'fl-path'); sv.appendChild(p); return p; }
  function dot(sv, x, y) { var c = document.createElementNS(NS, 'circle'); c.setAttribute('cx', x); c.setAttribute('cy', y); c.setAttribute('r', 4); c.setAttribute('class', 'fl-dot'); sv.appendChild(c); return c; }
  function scrub(sec) { return A.onScroll({ target: sec, enter: 'bottom top', leave: 'center center', sync: .4 }); }
  function seen(tl, el) { if (el.getBoundingClientRect().top < innerHeight - 40) { tl.play(); return; } var io = new IntersectionObserver(function (es) { if (es.some(function (e) { return e.isIntersecting; })) { io.disconnect(); tl.play(); } }, { rootMargin: '0px 0px -60px 0px' }); io.observe(el); }
  var tls = [];

  /* inizio pagina: la lampadina scende dal filo, oscilla e si accende */
  var heroPath = null;
  function heroY0(q) { return window.matchMedia && matchMedia('(max-width: 760px)').matches ? Math.max(0, q.y - 40) : 0; }
  function lampPos(lamp, sec) { var x = lamp.offsetWidth / 2, y = 0, el = lamp; while (el && el !== sec) { x += el.offsetLeft; y += el.offsetTop; el = el.offsetParent; } return { x: x, y: y }; }
  function heroLine() {
    var sec = document.getElementById('top'), lamp = sec && sec.querySelector('.hl-lamp'); if (!lamp || !heroPath) return;
    var sv = heroPath.ownerSVGElement, w = sec.scrollWidth, h = sec.scrollHeight;
    sv.setAttribute('width', w); sv.setAttribute('height', h); sv.setAttribute('viewBox', '0 0 ' + w + ' ' + h);
    var q = lampPos(lamp, sec);
    heroPath.setAttribute('d', 'M ' + q.x + ' ' + heroY0(q) + ' L ' + q.x + ' ' + (q.y + 1));
  }
  function hero() {
    var sec = document.getElementById('top'); if (!sec) return;
    var lamp = sec.querySelector('.hl-lamp'); if (!lamp) return;
    var glass = lamp.querySelector('.glass'), halo = lamp.querySelector('.hl-halo'), cap = sec.querySelector('.hl-cap');
    sec.style.position = 'relative'; sec.classList.add('fl-on');
    var sv = layer(sec), q = lampPos(lamp, sec);
    heroPath = line(sv, 'M ' + q.x + ' ' + heroY0(q) + ' L ' + q.x + ' ' + (q.y + 1));
    var glow = function (a) { return 'drop-shadow(0 0 ' + (14 * a) + 'px rgba(217,67,43,' + (.8 * a) + '))'; };
    var tl = A.createTimeline({ delay: 150 });
    tl.add(sec.querySelectorAll('.fl-in-hero'), { opacity: [0, 1], translateY: [22, 0], ease: 'outQuad', duration: 600, delay: A.stagger(110) }, 0)
      .add(A.svg.createDrawable(heroPath), { draw: ['0 0', '0 1'], ease: 'inOutSine', duration: 700 }, 150)
      .add(lamp, { opacity: [0, 1], translateY: [-40, 0], ease: 'outQuad', duration: 500 }, 650)
      .add(lamp, { rotate: [{ to: 7, duration: 380, ease: 'outSine' }, { to: -5, duration: 620, ease: 'inOutSine' }, { to: 3, duration: 560, ease: 'inOutSine' }, { to: -1.5, duration: 520, ease: 'inOutSine' }, { to: 0, duration: 480, ease: 'inOutSine' }] }, 700)
      .add(glass, { opacity: [.25, .9], ease: 'linear', duration: 60 }, 1400)
      .add(glass, { opacity: [.9, .3], ease: 'linear', duration: 70 }, 1460)
      .add(glass, { opacity: [.3, .95], ease: 'linear', duration: 60 }, 1620)
      .add(glass, { opacity: [.95, .45], ease: 'linear', duration: 90 }, 1680)
      .add(glass, { opacity: [.45, 1], filter: [glow(0), glow(1)], ease: 'outQuad', duration: 380 }, 1830)
      .add(halo, { opacity: [0, 1], ease: 'outQuad', duration: 900 }, 1830)
      .add(cap, { opacity: [0, 1], translateY: [10, 0], ease: 'outQuad', duration: 500 }, 2100);
    tls.push(tl);
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(heroLine);
    setTimeout(heroLine, 700); setTimeout(heroLine, 2600);
  }
  /* come si lavora: un filo dritto passa dietro i passi, a metà foto */
  function come() {
    var sec = document.getElementById('come'); if (!sec) return;
    var ol = sec.querySelector('.cw'), lis = [].slice.call(ol.querySelectorAll(':scope > li')); if (!lis.length) return;
    sec.classList.add('fl-on');
    var fig = lis[0].querySelector('figure'), sv = layer(ol), W = ol.scrollWidth;
    var y = lis[0].offsetTop + (fig ? fig.offsetHeight * .5 : lis[0].offsetHeight * .3);
    var p = line(sv, 'M 0 ' + y + ' L ' + W + ' ' + y);
    var tl = A.createTimeline({ autoplay: scrub(sec) });
    tl.add(sec.querySelector('.fl-in-come'), { opacity: [0, 1], translateY: [14, 0], duration: 250, ease: 'outQuad' }, 0)
      .add(A.svg.createDrawable(p), { draw: ['0 0', '0 1'], ease: 'linear', duration: 800 }, 100);
    lis.forEach(function (li, i) { tl.add(li, { translateY: [36, 0], ease: 'outQuad', duration: 380 }, 200 + i * 150); });
    tls.push(tl);
  }
  /* bottega aperta: le card arrivano sul banco */
  function aperta() {
    var sec = document.getElementById('aperta'); if (!sec) return;
    var cards = [].slice.call(sec.querySelectorAll('.ap-card')); if (!cards.length) return;
    sec.style.position = 'relative'; sec.classList.add('fl-on');
    var sv = layer(sec), first = rel(cards[0], sec), last = rel(cards[cards.length - 1], sec);
    var by = last.y + last.h + 14, W = sec.clientWidth;
    var p = line(sv, 'M ' + (W < 700 ? 0 : first.x - 30) + ' ' + by + ' C ' + (first.x + 80) + ' ' + (by + 6) + ', ' + (last.x + last.w - 80) + ' ' + (by - 6) + ', ' + (W + 4) + ' ' + by);
    var tl = A.createTimeline({ autoplay: scrub(sec) });
    tl.add(sec.querySelectorAll('.fl-in-ap'), { opacity: [0, 1], translateY: [16, 0], ease: 'outQuad', duration: 260, delay: A.stagger(70) }, 0)
      .add(A.svg.createDrawable(p), { draw: ['0 0', '0 1'], ease: 'linear', duration: 600 }, 150);
    cards.forEach(function (c, i) { tl.add(c, { opacity: [0, 1], translateY: [40, 0], ease: 'outQuad', duration: 380 }, 350 + i * 180); });
    tls.push(tl);
  }

  /* chiusura: la frase, e il filo che regge il modulo */
  function fine() {
    var q = document.querySelector('.fl-quote'), sec = document.getElementById('scrivimi'); if (!q || !sec) return;
    var box = q.parentNode; box.style.position = 'relative'; box.classList.add('fl-on');
    var card = sec.firstElementChild; sec.style.position = 'relative'; sec.classList.add('fl-on');
    var sv = layer(box), r = rel(q, box), y = r.y + r.h + 22, cx = r.x + r.w / 2;
    var under = line(sv, 'M ' + (cx - 90) + ' ' + y + ' C ' + (cx - 40) + ' ' + (y - 8) + ', ' + (cx + 20) + ' ' + (y + 8) + ', ' + cx + ' ' + y + ' L ' + cx + ' ' + (box.scrollHeight + 2));
    var sv2 = layer(sec), c = rel(card, sec), ccx = c.x + c.w / 2;
    var drop = line(sv2, 'M ' + ccx + ' 0 L ' + ccx + ' ' + (c.y + 10)); var pin = dot(sv2, ccx, c.y + 10);
    var tl = A.createTimeline({ autoplay: false });
    tl.add(q, { opacity: [0, 1], translateY: [18, 0], ease: 'outQuad', duration: 400 }, 0)
      .add(A.svg.createDrawable(under), { draw: ['0 0', '0 1'], ease: 'linear', duration: 600 }, 300);
    tls.push(tl); seen(tl, q);
    var tl2 = A.createTimeline({ autoplay: false });
    tl2.add(A.svg.createDrawable(drop), { draw: ['0 0', '0 1'], ease: 'linear', duration: 300 }, 0)
       .add(pin, { opacity: [0, 1], scale: [0, 1], duration: 100, ease: 'outBack(2)' }, 280)
       .add(card, { opacity: [0, 1], translateY: [-50, 0], rotate: [-5, .4], ease: 'outBack(1.3)', duration: 450 }, 300)
       .add(card.querySelectorAll('label, button'), { opacity: [0, 1], translateY: [10, 0], ease: 'outQuad', duration: 200, delay: A.stagger(60) }, 650);
    tls.push(tl2); seen(tl2, sec);
  }

  function all() { tls.forEach(function (t) { t.revert(); }); tls = []; hero(); come(); aperta(); fine(); }
  var heroDone = false;
  function run() { if (!heroDone) { heroDone = true; all(); } }
  var t; window.addEventListener('resize', function () { clearTimeout(t); t = setTimeout(function () { tls.slice(1).forEach(function (x) { x.revert(); }); tls = tls.slice(0, 1); heroLine(); come(); aperta(); fine(); }, 250); });
  if (document.readyState === 'complete') run(); else window.addEventListener('load', run);
})();
</script>
<?php
get_footer();
