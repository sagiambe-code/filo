<?php
/**
 * Pagina «Bottega aperta»: il test «Ti trovano?» e le guide.
 *
 * @package Filo
 */

get_header();
?>
<style>
.hero-pol{flex:0 1 360px;max-width:400px;margin:0 0 0 auto;transform:rotate(-1.6deg)}
@media (max-width:760px){.hero-pol{flex-basis:100%;max-width:340px;margin:8px auto 0}}
</style>
<section style="padding: clamp(48px, 8vw, 104px) 0 clamp(40px, 6vw, 72px); display: flex; flex-wrap: wrap; align-items: center; gap: 40px 64px">
<div style="flex: 1 1 400px; min-width: 0">
<p class="m" style="margin: 0 0 24px; color: var(--mute)">Bottega aperta</p>
<h1 class="h" style="margin: 0; font-size: clamp(44px, 6.4vw, 92px); line-height: .92; font-weight: 600; letter-spacing: -.045em">Sul banco,<br>per chi passa.</h1>
<p style="margin: 32px 0 0; max-width: 34em; font-size: clamp(19px, 1.7vw, 22px); line-height: 1.5">Attrezzi che la bottega usa ogni giorno, lasciati qui per chi ha un’attività da far trovare. Prendi quello che ti serve: non chiediamo la mail in cambio.</p>
</div>
<figure class="hero-pol" style="background: var(--frame); padding: 12px 12px 0; box-shadow: 0 1px 2px rgba(0,0,0,.08), 0 10px 30px rgba(0,0,0,.09)">
<?php $filo_m = function ( $slug, $file ) { $a = get_posts( array( 'post_type' => 'attachment', 'name' => $slug, 'posts_per_page' => 1 ) ); return $a ? wp_get_attachment_url( $a[0]->ID ) : get_template_directory_uri() . '/assets/img/' . $file; }; ?>
<video class="luce" muted playsinline preload="metadata" poster="<?php echo esc_url( $filo_m( 'lampadina-accesa-start', 'lampadina-accesa-start.jpg' ) ); ?>" data-end="<?php echo esc_url( $filo_m( 'lampadina-accesa-end', 'lampadina-accesa-end.jpg' ) ); ?>" width="600" height="750" aria-label="Una lampadina appesa a un filo vermiglio che oscilla, si spegne e poi si accende" style="display: block; width: 100%; height: auto; aspect-ratio: 4 / 5; object-fit: cover; background: #1b1916"><source src="<?php echo esc_url( $filo_m( 'lampadina-accesa', 'lampadina-accesa.mp4' ) ); ?>" type="video/mp4"></video>
<figcaption style="font-style: italic; font-size: 16px; color: #3A3732; padding: 14px 4px 18px">Entra pure, la luce è accesa.</figcaption>
</figure>
</section>

<section id="lista" style="border-top: 1px solid var(--ink); padding: 48px 0 72px; display: flex; flex-wrap: wrap; gap: 32px 64px">
<div style="flex: 1 1 280px; min-width: 0">
<p class="m" style="margin: 0 0 14px; color: var(--accent)">Strumento</p>
<h2 class="h" style="margin: 0 0 16px; font-size: clamp(30px, 3.4vw, 44px); line-height: 1; font-weight: 600">Ti trovano?</h2>
<p style="margin: 0 0 24px; font-size: 18px; line-height: 1.5">Undici domande da farti col telefono in mano. Cinque minuti, e sai quali lampadine della tua insegna sono accese e quali no.</p>
<p class="h" style="margin: 0 0 6px; font-size: 22px; font-weight: 600" aria-live="polite" data-progress>Da cominciare</p>
<button type="button" class="reset m" data-reset>Ricomincia</button>
</div>
<div style="flex: 999 1 520px; min-width: 0; display: flex; flex-direction: column; gap: 32px">
<fieldset style="border: 0; margin: 0; padding: 0">
<legend class="m" style="padding: 0 0 6px; color: var(--mute)">Su Google</legend>
<label class="chk"><input type="checkbox" data-check="a0"><span>Cerchi il nome della tua attività e compare la scheda giusta, con gli orari aggiornati</span></label>
<label class="chk"><input type="checkbox" data-check="a1"><span>Ci sono foto recenti, fatte con la luce buona</span></label>
<label class="chk"><input type="checkbox" data-check="a2"><span>Rispondi alle recensioni, anche a quelle storte</span></label>
<label class="chk"><input type="checkbox" data-check="a3"><span>Il telefono della scheda squilla davvero</span></label>
</fieldset>
<fieldset style="border: 0; margin: 0; padding: 0">
<legend class="m" style="padding: 0 0 6px; color: var(--mute)">Sul sito</legend>
<label class="chk"><input type="checkbox" data-check="b0"><span>Si apre bene dal telefono</span></label>
<label class="chk"><input type="checkbox" data-check="b1"><span>In tre secondi si capisce cosa fai e dove sei</span></label>
<label class="chk"><input type="checkbox" data-check="b2"><span>C’è un modo immediato per chiamarti o scriverti</span></label>
<label class="chk"><input type="checkbox" data-check="b3"><span>C’è almeno una pagina in inglese</span></label>
</fieldset>
<fieldset style="border: 0; margin: 0; padding: 0">
<legend class="m" style="padding: 0 0 6px; color: var(--mute)">Tutto il resto</legend>
<label class="chk"><input type="checkbox" data-check="c0"><span>Chi cerca quello che fai, dove lo fai, ti trova tra i primi risultati</span></label>
<label class="chk"><input type="checkbox" data-check="c1"><span>Social e sito dicono le stesse cose, con gli stessi orari</span></label>
<label class="chk"><input type="checkbox" data-check="c2"><span>Se chiedi a un’intelligenza artificiale di consigliarti un posto come il tuo, ti nomina</span></label>
</fieldset>
</div>
</section>

<?php get_template_part( 'template-parts/guide' ); ?>

<section style="border-top: 1px solid var(--line); padding: clamp(48px, 8vw, 88px) 0; text-align: center">
<p style="margin: 0 auto 24px; max-width: 26em; font-size: 22px; line-height: 1.45; font-style: italic">Qualche lampadina è rimasta spenta? La bottega può accendere la tua insegna.</p>
<a href="<?php echo esc_url( filo_url( 'insegna-accesa' ) ); ?>" class="m" style="border-bottom: 1px solid var(--accent); padding-bottom: 2px">Insegna accesa</a>
</section>
<script>
(function(){var v=document.querySelector('video.luce');if(!v)return;
if(window.matchMedia&&matchMedia('(prefers-reduced-motion: reduce)').matches){v.poster=v.dataset.end;v.removeAttribute('autoplay');return;}
if(!('IntersectionObserver' in window)){v.poster=v.dataset.end;return;}
var io=new IntersectionObserver(function(e){if(e[0].isIntersecting){io.disconnect();var p=v.play();if(p&&p.catch)p.catch(function(){v.poster=v.dataset.end;});}},{threshold:.5});io.observe(v);})();
</script>
<?php
get_footer();
