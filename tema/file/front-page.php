<?php
/**
 * Home.
 *
 * @package Filo
 */

get_header();
?>
<style>
.ap-grid{display:grid;grid-template-columns:minmax(0,4fr) minmax(0,4fr) minmax(0,4fr);gap:clamp(20px,3vw,32px);align-items:stretch}.ap-grid>div:first-child{align-self:start}.ap-img{aspect-ratio:6/5}.ap-card{transition:transform .2s}.ap-card:hover{transform:translateY(-3px)}@media (max-width:900px){.ap-grid{grid-template-columns:1fr 1fr}.ap-grid>div:first-child{grid-column:1/-1}}@media (max-width:560px){.ap-grid{grid-template-columns:1fr}.ap-img{aspect-ratio:16/9}}@media (prefers-reduced-motion:reduce){.ap-card{transition:none}}

.pi-grid{display:grid;grid-template-columns:minmax(0,5fr) minmax(0,7fr);gap:clamp(32px,6vw,80px);align-items:center}.pi-grid figure{max-width:440px}@media (max-width:800px){.pi-grid{grid-template-columns:1fr}.pi-grid figure{max-width:360px;margin:0 auto}}

.cw{list-style:none;margin:0;padding:0;display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:24px}
.cw-hint{display:none}
@media (max-width:900px){.cw{display:flex;overflow-x:auto;scroll-snap-type:x mandatory;gap:16px;margin:0 calc(-1 * clamp(16px, 4vw, 40px));padding:0 clamp(16px, 4vw, 40px) 8px;scroll-padding:0 clamp(16px, 4vw, 40px);scrollbar-width:none}.cw::-webkit-scrollbar{display:none}.cw>li{flex:0 0 min(76vw, 320px);scroll-snap-align:start}.cw-hint{display:inline}}
</style>
<section id="top" style="display: flex; flex-wrap: wrap; gap: 40px; padding: clamp(40px, 7vw, 88px) 0 clamp(48px, 8vw, 96px); align-items: center">
<div style="flex: 1 1 380px; min-width: 0">
<p class="m" style="margin: 0 0 28px; color: var(--mute)">La bottega</p>
<h1 class="h" style="margin: 0; font-size: clamp(46px, 6.6vw, 100px); line-height: .9; font-weight: 600; letter-spacing: -.045em">Chi ti cerca,<br>ti trova.<br><span style="display: block; margin-top: .22em; font-family: 'Literata', Georgia, serif; font-style: italic; font-weight: 400; font-size: .5em; line-height: 1.1; letter-spacing: -.01em">Con le parole giuste.</span></h1>
<p style="margin: 40px 0 0; max-width: 34em; font-size: clamp(19px, 1.7vw, 22px); line-height: 1.5">Filo è una piccola bottega che costruisce siti per professionisti e non solo, ne scrive i testi e li accende dove la gente cerca davvero.</p>
<div style="display: flex; flex-wrap: wrap; gap: 12px; margin-top: 36px">
<a href="<?php echo esc_url( filo_url( 'insegna-accesa' ) ); ?>" class="btn fill m">Accendi l’insegna</a>
<a href="#scrivimi" class="btn m">Scrivi alla bottega</a>
</div>
</div>
<figure style="flex: 1 1 300px; min-width: 0; max-width: clamp(280px, 42vw, 560px); margin: 0 auto; position: relative">
<div style="background: var(--frame); padding: 12px 12px 0; transform: rotate(-1.6deg); box-shadow: 0 1px 2px rgba(0,0,0,.08), 0 10px 30px rgba(0,0,0,.09)">
<?php $filo_foto = get_posts( array( 'post_type' => 'attachment', 'name' => 'lampadina-accesa-foto-v2', 'posts_per_page' => 1 ) ); $filo_foto_src = $filo_foto ? wp_get_attachment_image_url( $filo_foto[0]->ID, 'large' ) : get_template_directory_uri() . '/assets/img/lampadina-accesa-foto-v2.jpg'; ?>
<img src="<?php echo esc_url( $filo_foto_src ); ?>" alt="Una lampadina accesa appesa a un filo vermiglio, su un fondo scuro" width="720" height="900" fetchpriority="high" style="display: block; width: 100%; height: auto; aspect-ratio: 4 / 5; object-fit: cover; background: #1b1916">
<figcaption style="font-style: italic; font-size: 16px; color: #3A3732; padding: 14px 4px 18px">Fi·lo, s.m. – quello che tiene accesa la lampadina.</figcaption>
</div>
</figure>
</section>

<section id="piazza" style="border-top: 1px solid var(--ink); padding: 64px 0 88px">
<p class="m" style="margin: 0 0 48px; color: var(--mute); text-align: center">La piazza e la casa</p>
<div class="pc-top" style="position: relative; max-width: 980px; margin: 0 auto">
<svg class="thread-h" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true" style="position: absolute; inset: 0; width: 100%; height: 100%; overflow: visible; pointer-events: none">
<path d="M25 62 C 26 76, 66 78, 75 64 C 84 90, 52 84, 50 100" fill="none" stroke="var(--accent)" stroke-width="2" stroke-linecap="round" vector-effect="non-scaling-stroke"></path>
</svg>
<svg class="thread-v" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true" style="position: absolute; inset: 0; width: 100%; height: 100%; overflow: visible; pointer-events: none">
<path d="M50 29 C 26 33, 74 41, 50 46 M50 87 C 40 92, 60 96, 50 100" fill="none" stroke="var(--accent)" stroke-width="2" stroke-linecap="round" vector-effect="non-scaling-stroke"></path>
</svg>
<div class="pc-cols" style="position: relative; display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 40px 96px; padding-bottom: 150px; text-align: center">
<div>
<h2 class="h" style="margin: 0 0 14px; font-size: clamp(30px, 3.6vw, 46px); line-height: 1; font-weight: 600">La piazza</h2>
<p style="margin: 0 auto; max-width: 19em; font-size: 19px; line-height: 1.55">I social sono la piazza: ci si incontra, ci si mostra, si guarda chi passa. È bello starci, ma non è casa tua.</p>
</div>
<div>
<h2 class="h" style="margin: 0 0 14px; font-size: clamp(30px, 3.6vw, 46px); line-height: 1; font-weight: 600">La casa</h2>
<p style="margin: 0 auto; max-width: 19em; font-size: 19px; line-height: 1.55">Chi ti vuole trovare davvero ha bisogno di un indirizzo. Uno spazio tuo, per raccontare la tua storia con calma, che resta tuo anche quando la piazza cambia.</p>
</div>
</div>
</div>
<div style="display: flex; flex-direction: column; align-items: center; text-align: center">
<svg viewBox="0 0 24 74" width="22" height="68" aria-hidden="true" style="display: block; overflow: visible"><path class="glass" d="M12 0 C 20 0 24 7 24 15 C 24 23 19 28 17.5 33 L 17.5 38 L 6.5 38 L 6.5 33 C 5 28 0 23 0 15 C 0 7 4 0 12 0 Z" fill="var(--accent)" transform="translate(0 74) scale(1 -1)"></path><rect x="6.5" y="0" width="11" height="34.5" fill="currentColor"></rect><rect x="6.5" y="22" width="11" height="1.6" fill="var(--paper)"></rect><rect x="6.5" y="27" width="11" height="1.6" fill="var(--paper)"></rect></svg>
<p class="h" style="margin: 36px auto 0; max-width: 16em; padding: 0 12px; box-sizing: border-box; overflow-wrap: break-word; font-size: clamp(22px, 5.4vw, 42px); line-height: 1.15; font-weight: 600; letter-spacing: -.025em">La bottega costruisce la tua casa, e ci accende l’insegna.</p>
<a href="#insegna" class="m" style="margin-top: 28px; border-bottom: 1px solid var(--accent); padding-bottom: 2px">Come si accende</a>
</div>
</section>

<section id="perche" style="border-top: 1px solid var(--ink); padding: 64px 0 80px">
<div class="pi-grid">
<figure style="margin: 0; background: var(--frame); padding: 12px 12px 0; transform: rotate(1.2deg); box-shadow: 0 1px 2px rgba(0,0,0,.08), 0 10px 30px rgba(0,0,0,.09)">
<?php $filo_pi = get_posts( array( 'post_type' => 'attachment', 'name' => 'chi-ascolto', 'posts_per_page' => 1 ) ); $filo_pi_src = $filo_pi ? wp_get_attachment_image_url( $filo_pi[0]->ID, 'large' ) : get_template_directory_uri() . '/assets/img/chi-ascolto.jpg'; ?>
<div style="aspect-ratio: 4 / 5; overflow: hidden; background: #1b1916"><img src="<?php echo esc_url( $filo_pi_src ); ?>" alt="Un uomo e una donna seduti a un tavolino di un caffè, lei parla e lui prende appunti su un quaderno" width="928" height="1152" loading="lazy" style="display: block; width: 100%; height: 118%; object-fit: cover; object-position: center top"></div>
<figcaption style="font-style: italic; font-size: 16px; color: #3A3732; padding: 14px 4px 18px">Il quaderno, il caffè, la prima pagina.</figcaption>
</figure>
<div>
<p class="m" style="margin: 0 0 14px; color: var(--mute)">Perché la bottega</p>
<h2 class="h" style="margin: 0; font-size: clamp(36px, 5vw, 60px); font-weight: 600; line-height: 1.02; letter-spacing: -.035em">Si comincia da un racconto.</h2>
<ul style="list-style: none; margin: 36px 0 0; padding: 0">
<li style="padding: 16px 0; border-top: 1px solid var(--line)"><span class="h" style="font-weight: 600; font-size: 21px">Il sito, scritto bene.</span> <span style="font-size: 18px; line-height: 1.5">Poche pagine, le parole giuste, le tue foto vere.</span></li>
<li style="padding: 16px 0; border-top: 1px solid var(--line)"><span class="h" style="font-weight: 600; font-size: 21px">La scheda Google, in ordine.</span> <span style="font-size: 18px; line-height: 1.5">Orari, foto e recensioni, sulla mappa e nelle risposte delle intelligenze artificiali.</span></li>
<li style="padding: 16px 0; border-top: 1px solid var(--line); border-bottom: 1px solid var(--line)"><span class="h" style="font-weight: 600; font-size: 21px">La luce sempre accesa.</span> <span style="font-size: 18px; line-height: 1.5">Una persona che risponde, anche su WhatsApp, e tiene tutto aggiornato.</span></li>
</ul>
<p style="margin: 28px 0 0; font-style: italic; font-size: 20px">Gli attrezzi ce li hanno tutti. La mano no.</p>
<a href="<?php echo esc_url( filo_url( 'insegna-accesa' ) ); ?>" class="btn m" style="margin-top: 28px">Scopri Insegna accesa</a>
</div>
</div>
</section>


<?php $filo_img = function ( $slug ) { global $wpdb; $a = get_posts( array( 'post_type' => 'attachment', 'name' => $slug, 'posts_per_page' => 1 ) ); $id = $a ? $a[0]->ID : (int) $wpdb->get_var( $wpdb->prepare( "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'attachment' AND post_name LIKE %s ORDER BY ID ASC LIMIT 1", $wpdb->esc_like( $slug ) . '-%' ) ); return $id ? wp_get_attachment_image_url( $id, 'large' ) : get_template_directory_uri() . '/assets/img/' . $slug . '.jpg'; }; ?>
<section id="come" style="border-top: 1px solid var(--line); padding: 56px 0 72px">
<div style="display: flex; justify-content: center; align-items: baseline; gap: 16px; margin: 0 0 32px">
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
<p class="m" style="margin: 0 0 14px; color: var(--mute)">Bottega aperta</p>
<h2 class="h" style="margin: 0; font-size: clamp(34px, 4.4vw, 56px); line-height: 1; font-weight: 600">Sul banco,<br>per chi passa.</h2>
<p style="margin: 20px 0 0; max-width: 20em; font-size: 18px; line-height: 1.5">Attrezzi gratuiti per chi ha un’attività da far trovare. Prendi quello che ti serve.</p>
<a href="<?php echo esc_url( filo_url( 'bottega-aperta' ) ); ?>" class="btn m" style="margin-top: 28px">Tutto il banco</a>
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
<blockquote style="margin: 0 auto; max-width: 22em; font-style: italic; font-size: clamp(26px, 3.4vw, 40px); line-height: 1.25">«Un sito è una bottega con la porta sempre aperta: conviene che dentro ci sia qualcuno capace di dire buongiorno.»</blockquote>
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
<?php
get_footer();
