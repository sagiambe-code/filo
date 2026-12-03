<?php
/**
 * Pagina «Chi c’è dietro».
 *
 * @package Filo
 */

get_header();
?>
<style>
.cw{list-style:none;margin:0;padding:0;display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:24px}
.cw-hint{display:none}
@media (max-width:900px){.cw{display:flex;overflow-x:auto;scroll-snap-type:x mandatory;gap:16px;margin:0 calc(-1 * clamp(16px, 4vw, 40px));padding:0 clamp(16px, 4vw, 40px) 8px;scroll-padding:0 clamp(16px, 4vw, 40px);scrollbar-width:none}.cw::-webkit-scrollbar{display:none}.cw>li{flex:0 0 min(76vw, 320px);scroll-snap-align:start}.cw-hint{display:inline}}
</style>
<section style="padding: clamp(48px, 8vw, 104px) 0 clamp(40px, 6vw, 64px)">
<p class="m" style="margin: 0 0 24px; color: var(--mute)">Chi c’è dietro</p>
<h1 class="h" style="margin: 0; font-size: clamp(44px, 6.4vw, 92px); line-height: .92; font-weight: 600; letter-spacing: -.045em">Il codice è<br>metà della storia.</h1>
</section>

<section style="border-top: 1px solid var(--ink); padding: 56px 0 80px; display: flex; flex-wrap: wrap; gap: 48px 72px; align-items: flex-start">
<div style="flex: 999 1 520px; min-width: 0; max-width: 680px">
<p style="margin: 0 0 26px; font-size: clamp(21px, 2vw, 25px); line-height: 1.5">Sono Salvatore, sono nato a Palermo, e oggi vivo nella punta della Sicilia, dove le Egadi si vedono dalla finestra.</p>
<p style="margin: 0 0 26px; font-size: 20px; line-height: 1.6">Sono un informatico: da anni curo i siti e l’e-commerce di aziende, tra cataloghi, schede prodotto in più lingue, prezzi che devono tornare, clienti che scrivono da mezzo mondo e spedizioni che devono arrivare intere. È lì che ho imparato che un sito non è finito quando funziona, ma quando qualcuno trova quello che cerca senza dover telefonare.</p>
<p style="margin: 0 0 26px; font-size: 20px; line-height: 1.6">Prima del colore e dei caratteri mi interessa dove cade la luce: quale frase si legge per prima, quale resta in ombra finché non serve, dove ci si ferma.</p>
<p style="margin: 0 0 26px; font-size: 20px; line-height: 1.6">Poi c’è l’altra metà, quella che in ufficio non si vede: leggo molto, scrivo una newsletter, fotografo quello che incontro, e ho imparato che le parole giuste fanno lo stesso lavoro del codice buono, tengono in piedi le cose senza farsi notare.</p>
<p style="margin: 0; font-size: 20px; line-height: 1.6">Filo nasce quando le due metà finiscono sullo stesso tavolo. È una bottega piccola e lo resterà: dietro ogni sito ci sono persone, che rispondono alle mail, bevono il caffè con te e alla fine ti consegnano le chiavi.</p>
</div>
<div style="flex: 1 1 280px; max-width: 360px; display: flex; flex-direction: column; gap: 40px">
<figure style="margin: 0; background: var(--frame); padding: 12px 12px 0; box-shadow: 0 1px 2px rgba(0,0,0,.08), 0 10px 30px rgba(0,0,0,.09); transform: rotate(1.8deg)">
<?php $filo_ritratto = get_posts( array( 'post_type' => 'attachment', 'name' => 'salvatore', 'posts_per_page' => 1 ) ); $filo_ritratto_src = $filo_ritratto ? wp_get_attachment_image_url( $filo_ritratto[0]->ID, 'large' ) : get_template_directory_uri() . '/assets/img/salvatore.jpg'; ?>
<img src="<?php echo esc_url( $filo_ritratto_src ); ?>" alt="Salvatore Giambelluca, in giacca e camicia nere, davanti a un muro grigio" width="640" height="800" style="display: block; width: 100%; height: auto; aspect-ratio: 4 / 5; object-fit: cover; background: var(--ph)">
<figcaption style="font-style: italic; font-size: 16px; color: #3A3732; padding: 14px 4px 18px">Vestito come l’inchiostro. La lampadina è fuori campo.</figcaption>
</figure>
<dl style="margin: 0; display: flex; flex-direction: column; gap: 18px">
<div style="border-top: 1px solid var(--line); padding-top: 12px">
<dt class="m" style="color: var(--mute); margin-bottom: 6px">Il banco</dt>
<dd style="margin: 0; font-size: 18px; line-height: 1.45">Sicilia. Si lavora anche a distanza.</dd>
</div>
<div style="border-top: 1px solid var(--line); padding-top: 12px">
<dt class="m" style="color: var(--mute); margin-bottom: 6px">Gli attrezzi</dt>
<dd style="margin: 0; font-size: 18px; line-height: 1.45">Carta e matita, prima di tutto, poi il codice scritto su misura, riga per riga. WordPress quando serve che tu possa cambiare le cose da solo, Google per farti trovare, e una macchina fotografica per le foto vere.</dd>
</div>
<div style="border-top: 1px solid var(--line); padding-top: 12px">
<dt class="m" style="color: var(--mute); margin-bottom: 6px">Sul comodino</dt>
<dd style="margin: 0; font-size: 18px; line-height: 1.45"><i>Belle lettere</i>, di Domenico Starnone</dd>
</div>
</dl>
</div>
</section>

<section aria-labelledby="penso" style="border-top: 1px solid var(--ink); padding: 48px 0 80px">
<?php $filo_img = function ( $slug ) { global $wpdb; $a = get_posts( array( 'post_type' => 'attachment', 'name' => $slug, 'posts_per_page' => 1 ) ); $id = $a ? $a[0]->ID : (int) $wpdb->get_var( $wpdb->prepare( "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'attachment' AND post_name LIKE %s ORDER BY ID ASC LIMIT 1", $wpdb->esc_like( $slug ) . '-%' ) ); return $id ? wp_get_attachment_image_url( $id, 'large' ) : ''; }; ?>
<div style="display: flex; align-items: baseline; gap: 16px; margin: 0 0 32px">
<h2 id="penso" class="m" style="margin: 0; color: var(--mute); font-weight: 400">Come la penso</h2>
<span class="m cw-hint" aria-hidden="true" style="color: var(--mute)">· scorri →</span>
</div>
<ul class="cw" tabindex="0" aria-label="Come la penso">
<li>
<?php $filo_src = $filo_img( 'chi-ascolto' ); ?>
<figure style="position: relative; margin: 0; aspect-ratio: 4 / 5; overflow: hidden; background: var(--card)">
<?php if ( $filo_src ) : ?><img src="<?php echo esc_url( $filo_src ); ?>" alt="Un uomo e una donna seduti a un tavolino di un caffè, lei parla e lui prende appunti su un quaderno" width="900" height="1125" loading="lazy" style="display: block; width: 100%; height: 100%; object-fit: cover; object-position: center top; height: 118%"><?php endif; ?>
</figure>
<h3 class="h" style="margin: 18px 0 0; font-size: 24px; font-weight: 600; line-height: 1.05">Capire prima di disegnare</h3>
<p style="margin: 14px 0 0; font-size: 17px; line-height: 1.5">Prima di aprire il computer si ascolta: chi sei, a chi parli, cosa deve succedere dopo che qualcuno ha letto la tua pagina.</p>
</li>
<li>
<?php $filo_src = $filo_img( 'chi-libretto' ); ?>
<figure style="position: relative; margin: 0; aspect-ratio: 4 / 5; overflow: hidden; background: var(--card)">
<?php if ( $filo_src ) : ?><img src="<?php echo esc_url( $filo_src ); ?>" alt="Una mano porge un quaderno cucito con filo vermiglio a un’altra mano, sopra un tavolino con un portatile chiuso e due tazzine" width="900" height="1125" loading="lazy" style="display: block; width: 100%; height: 100%; object-fit: cover; object-position: center"><?php endif; ?>
</figure>
<h3 class="h" style="margin: 18px 0 0; font-size: 24px; font-weight: 600; line-height: 1.05">Un sito che sai usare da solo</h3>
<p style="margin: 14px 0 0; font-size: 17px; line-height: 1.5">Una bottega che ti lega a sé per ogni virgola non ti sta aiutando. Alla fine ricevi le chiavi e un libretto d’istruzioni.</p>
</li>
<li>
<?php $filo_src = $filo_img( 'chi-parole' ); ?>
<figure style="position: relative; margin: 0; aspect-ratio: 4 / 5; overflow: hidden; background: var(--card)">
<?php if ( $filo_src ) : ?><img src="<?php echo esc_url( $filo_src ); ?>" alt="Un foglio stampato con una frase barrata a matita rossa e una nuova frase scritta a mano, accanto a un portatile aperto" width="900" height="1125" loading="lazy" style="display: block; width: 100%; height: 100%; object-fit: cover; object-position: center"><?php endif; ?>
</figure>
<h3 class="h" style="margin: 18px 0 0; font-size: 24px; font-weight: 600; line-height: 1.05">Le parole contano quanto il codice</h3>
<p style="margin: 14px 0 0; font-size: 17px; line-height: 1.5">Un sito che funziona ma non si capisce è una porta che si apre su una stanza vuota.</p>
</li>
<li>
<?php $filo_src = $filo_img( 'chi-piccola' ); ?>
<figure style="position: relative; margin: 0; aspect-ratio: 4 / 5; overflow: hidden; background: var(--card)">
<?php if ( $filo_src ) : ?><img src="<?php echo esc_url( $filo_src ); ?>" alt="Una bacheca di sughero quasi vuota con tre polaroid unite da un filo vermiglio" width="900" height="1125" loading="lazy" style="display: block; width: 100%; height: 100%; object-fit: cover; object-position: center"><?php endif; ?>
</figure>
<h3 class="h" style="margin: 18px 0 0; font-size: 24px; font-weight: 600; line-height: 1.05">Piccola per scelta</h3>
<p style="margin: 14px 0 0; font-size: 17px; line-height: 1.5">Pochi lavori alla volta, seguiti dall’inizio alla fine dalle stesse persone, quelle che ti hanno offerto il caffè.</p>
</li>
</ul>
</section>

<section style="border-top: 1px solid var(--ink); padding: clamp(48px, 8vw, 96px) 0; text-align: center">
<h2 class="h" style="margin: 0 0 24px; font-size: clamp(34px, 4.6vw, 60px); line-height: 1; font-weight: 600">Il caffè lo offre<br>la bottega.</h2>
<a href="<?php echo esc_url( filo_url( 'contatti' ) ); ?>" class="btn fill m">Scrivi alla bottega</a>
</section>
<?php
get_footer();
