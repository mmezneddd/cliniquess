<?php
/**
 * Title: Savings Calculator
 * Slug: medafrique/calculator
 * Categories: medafrique
 * Description: Interactive cost comparison calculator. Headline/intro text and the "formula includes" list are editable blocks; the calculator widget itself is a functional HTML block (its dropdown options and prices are driven by assets/js/calculator.js, not the block editor - editing options here won't change the prices unless calculator.js is updated to match).
 */
?>
<!-- wp:group {"tagName":"section","className":"py-5 my-4","align":"full"} -->
<section id="estimateur" class="wp-block-group alignfull py-5 my-4">
<!-- wp:group {"className":"container"} -->
<div class="wp-block-group container">

<!-- wp:group {"className":"text-center mb-5"} -->
<div class="wp-block-group text-center mb-5">
<!-- wp:paragraph {"className":"section-eyebrow"} -->
<p class="section-eyebrow">Comparateur de Co&ucirc;ts</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":2,"className":"section-title"} -->
<h2 class="section-title">Estimez Vos &Eacute;conomies avec Med'Afrique</h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"text-muted mt-2"} -->
<p class="text-muted mt-2">Comparez le co&ucirc;t estim&eacute; d'un traitement dans votre pays ou &agrave; l'&eacute;tranger avec notre formule compl&egrave;te en Tunisie.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:html -->
<div class="calc-box row g-0 max-width-1000 mx-auto">
    <div class="col-lg-7 calc-form-side">
        <div class="mb-4">
            <label for="countrySelect" class="form-label-custom">Votre Pays de R&eacute;sidence</label>
            <select id="countrySelect" class="form-select form-select-custom w-100">
                <option value="Senegal" selected>S&eacute;n&eacute;gal</option>
                <option value="C&ocirc;teDIvoire">C&ocirc;te d'Ivoire</option>
                <option value="Cameroun">Cameroun</option>
                <option value="Gabon">Gabon</option>
            </select>
        </div>
        <div class="mb-4">
            <label for="procedureSelect" class="form-label-custom">Intervention M&eacute;dicale</label>
            <select id="procedureSelect" class="form-select form-select-custom w-100">
                <option value="Esth&eacute;tique">Chirurgie Esth&eacute;tique</option>
                <option value="Orthop&eacute;die">Chirurgie Orthop&eacute;dique</option>
                <option value="Dentaire">R&eacute;habilitation Dentaire Compl&egrave;te</option>
            </select>
        </div>
    </div>
    <div class="col-lg-5 calc-display-side">
        <div class="cost-row">
            <span class="cost-label">Co&ucirc;t estim&eacute; du traitement</span>
            <span id="localCostDisplay" class="cost-value">4 500 &euro;</span>
        </div>
        <div class="cost-row">
            <span class="cost-label">Formule Med'Afrique en Tunisie</span>
            <span id="tunisiaCostDisplay" class="cost-value tunisia">2 200 &euro;</span>
        </div>
        <div class="savings-highlight">
            <span class="cost-label d-block mb-1 text-white-50">&Eacute;conomie Estim&eacute;e</span>
            <div id="savingsAmountDisplay" class="savings-amount">2 300 &euro;</div>
            <div id="savingsPctDisplay" class="savings-pct mt-1">&Eacute;conomisez jusqu'&agrave; 50%</div>
        </div>
        <p class="small text-center text-white-50 mt-3 mb-0">*Les montants sont donn&eacute;s &agrave; titre indicatif et peuvent varier selon le diagnostic, la clinique et les besoins m&eacute;dicaux.</p>
    </div>
</div>
<!-- /wp:html -->

<!-- wp:group {"className":"alert alert-light border mt-4"} -->
<div class="wp-block-group alert alert-light border mt-4">
<!-- wp:paragraph -->
<p><strong>Notre formule comprend g&eacute;n&eacute;ralement :</strong></p>
<!-- /wp:paragraph -->
<!-- wp:list -->
<ul class="wp-block-list">
<!-- wp:list-item --><li>Consultation pr&eacute;op&eacute;ratoire</li><!-- /wp:list-item -->
<!-- wp:list-item --><li>Intervention chirurgicale</li><!-- /wp:list-item -->
<!-- wp:list-item --><li>Hospitalisation</li><!-- /wp:list-item -->
<!-- wp:list-item --><li>Transferts a&eacute;roport &harr; clinique</li><!-- /wp:list-item -->
<!-- wp:list-item --><li>Coordination m&eacute;dicale</li><!-- /wp:list-item -->
<!-- wp:list-item --><li>Suivi post-op&eacute;ratoire</li><!-- /wp:list-item -->
</ul>
<!-- /wp:list -->
</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
