
/**
 * Il gioco «Il visitatore sta per andarsene»: un sito finto da sistemare
 * prima che il visitatore chiuda la pagina. Si usa con filo_gioco().
 */
function filo_gioco( $titolo_tag = 'h2' ) {
	$wa  = 'https://wa.me/393801707593';
	$tag = in_array( $titolo_tag, array( 'h1', 'h2', 'h3' ), true ) ? $titolo_tag : 'h2';
	?>
<section id="gioco" class="gc" data-gioco>
<p class="m gc-occhiello">Un gioco da trenta secondi</p>
<<?php echo $tag; ?> class="h gc-titolo">Il visitatore sta per andarsene.</<?php echo $tag; ?>>
<p class="gc-intro">Questo è il sito di uno studio di architettura che non esiste. Qualcuno l’ha appena aperto, e la sua pazienza finisce in fretta. Sistema il sito prima che chiuda la pagina.</p>
<div class="gc-campo">
<div class="gc-tel-wrap">
<div class="gc-mini" aria-live="polite"><span class="m">Difetti <b data-g-n2>0</b> / 5</span><span class="gc-mini-t" data-g-ultimo>Sono cinque: tocca quello che non va.</span></div>
<div class="gc-tel">
<div class="gc-notch" aria-hidden="true"><span></span></div>
<div class="gc-paz"><div class="gc-paz-r"><span>Pazienza del visitatore</span><span data-g-sec>25 s</span></div><div class="gc-paz-b"><div data-g-barra></div></div></div>
<div class="gc-brutto" data-g-brutto>
<div class="gc-fs-head"><span>STUDIO NESSUNO</span><svg width="20" height="16" viewBox="0 0 20 16" aria-hidden="true"><path d="M2 3h16M2 8h16M2 13h16" stroke="#888" stroke-width="2" stroke-linecap="round"/></svg></div>
<button type="button" class="gc-tap" data-g="foto" aria-label="Metti a fuoco la foto"><span class="gc-foto" data-g-foto></span></button>
<div class="gc-fs-body">
<button type="button" class="gc-tap" data-g="testo" aria-label="Rendi leggibile il testo"><span class="gc-testo" data-g-testo>Lo studio opera da oltre vent’anni nel settore dell’architettura con professionalità, passione e attenzione al cliente, offrendo soluzioni innovative e su misura a 360 gradi.</span></button>
<button type="button" class="gc-tap gc-pdf" data-g="pdf" aria-label="Butta il PDF nel cestino"><svg width="14" height="16" viewBox="0 0 14 16" aria-hidden="true"><path d="M2 1h7l3 3v11H2z" fill="none" stroke="#1A4FB5" stroke-width="1.4"/></svg>Scarica il portfolio (PDF, 48 MB)</button>
<div class="gc-cestino" data-g-cestino hidden><svg width="18" height="20" viewBox="0 0 18 20" aria-hidden="true"><path d="M2 5h14M6 5V2h6v3M4 5l1 13h8l1-13" fill="none" stroke="#777" stroke-width="1.5" stroke-linejoin="round"/></svg><span data-g-cestino-t>Glub…</span></div>
<div class="gc-thumbs" aria-hidden="true"><span></span><span></span></div>
<p class="gc-modulo">Per richieste di preventivo compila il modulo nella pagina Contatti. Sarai ricontattato entro 72 ore lavorative.</p>
</div>
<button type="button" class="gc-num" data-g="tel" aria-label="Acchiappa il numero di telefono">tel. 0923 [•••]</button>
</div>
<div class="gc-bello" data-g-bello hidden>
<div class="gc-fb-head"><strong>Studio Nessuno</strong><span>Architetti</span></div>
<span class="gc-foto gc-foto-ok" aria-hidden="true"></span>
<div class="gc-fb-body">
<p class="gc-fb-t">Case e studi, a misura di chi li vive.</p>
<p class="gc-fb-p">Progettiamo ristrutturazioni e case nuove, dal primo sopralluogo al cantiere.</p>
<p class="gc-fb-l">Progetti →</p>
<span class="gc-fb-call">Chiama lo studio</span>
</div>
</div>
<button type="button" class="gc-tap gc-popup" data-g="popup" aria-label="Scaccia il popup"><strong data-g-pt>ISCRIVITI ALLA NEWSLETTER</strong><span data-g-ps>Le ultime tendenze dell’interior design ogni settimana</span><i aria-hidden="true"></i><b aria-hidden="true"></b></button>
<div class="gc-velo gc-start" data-g-start>
<p class="gc-v-t">Tocca i difetti per sistemarli.</p>
<p class="gc-v-p">Sono cinque. Uno scappa.</p>
<button type="button" class="gc-go" data-g-inizia>Inizia</button>
</div>
<div class="gc-squillo" data-g-squillo hidden><span class="gc-ring" aria-hidden="true"><svg width="18" height="18" viewBox="0 0 16 16"><path d="M3 1.5h3l1.5 3.5-2 1.3a8 8 0 0 0 4.2 4.2l1.3-2 3.5 1.5v3c0 .6-.4 1-1 1A13 13 0 0 1 2 2.5c0-.6.4-1 1-1z" fill="#fff"/></svg></span><span><strong>Squilla il telefono.</strong><span>Il visitatore chiama lo studio.</span></span></div>
<div class="gc-velo gc-perso" data-g-perso hidden>
<p class="gc-v-t">Pagina chiusa.</p>
<p class="gc-v-p">Il visitatore è andato dallo studio di fronte.</p>
<button type="button" class="gc-go gc-go-line" data-g-riprova>Riprova</button>
</div>
</div>
<p class="m gc-nota-tel">Sito inventato, per gioco.</p>
</div>
<div class="gc-pannello">
<div class="gc-conta"><p class="m">Difetti sistemati</p><p class="h"><span data-g-n>0</span><span class="gc-su"> / 5</span></p></div>
<ol class="gc-lista" aria-live="polite">
<li data-g-nota="popup"><span class="m">01</span><span class="gc-ind">Qualcosa copre la pagina.</span><span class="gc-ok"><strong>Il popup che torna</strong>Arriva prima di qualsiasi progetto, e se lo chiudi ci riprova. Al massimo un invito discreto in fondo.</span></li>
<li data-g-nota="foto"><span class="m">02</span><span class="gc-ind">Qualcosa è fuori fuoco.</span><span class="gc-ok"><strong>La foto sfocata</strong>Per un architetto le immagini sono il lavoro. La prima deve essere nitida.</span></li>
<li data-g-nota="testo"><span class="m">03</span><span class="gc-ind">Qualcosa non si legge.</span><span class="gc-ok"><strong>Il testo minuscolo e vuoto</strong>A 9 px non lo legge nessuno, e «a 360 gradi» lo scrivono tutti. Frasi vere, almeno a 17 px.</span></li>
<li data-g-nota="pdf"><span class="m">04</span><span class="gc-ind">Qualcosa pesa troppo.</span><span class="gc-ok"><strong>Il portfolio da 48 MB</strong>Sul telefono non si apre. I progetti vanno nelle pagine, uno per uno.</span></li>
<li data-g-nota="tel"><span class="m">05</span><span class="gc-ind">Qualcosa si nasconde.</span><span class="gc-ok"><strong>Il numero che scappa</strong>Chi cerca un architetto vuole parlarci. Telefono e WhatsApp sempre in vista.</span></li>
</ol>
<div class="gc-fine" data-g-fine hidden>
<p class="h gc-fine-t" data-g-fine-t>Il visitatore è rimasto.</p>
<p>Il tuo sito quanto tiene, prima che il visitatore se ne vada? Mandami il link e te lo dico, gratis.</p>
<div class="gc-fine-b"><a class="gc-wa" href="<?php echo esc_url( $wa ); ?>">Scrivimi su WhatsApp</a><button type="button" class="gc-go-line2" data-g-riprova>Gioca di nuovo</button></div>
</div>
</div>
</div>
</section>
	<?php
}
