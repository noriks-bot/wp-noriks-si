<?php
/**
 * Praznicna dostava: rdece obvestilo v okvircku "Dostava od ... do ..." pod gumbom za kosarico.
 * [praznicna-dostava 2026-12-18]
 *
 * Besedilo menja JS po datumu (ljubljanski cas) (stran je v LiteSpeed cache do 7 dni, zato PHP sam ne zadosca).
 * Datumi dostave pod obvestilom ostanejo (Dejan 18. 12. 2026). Predogled drugega dne samo na dev*: ?pd_datum=2026-12-23
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function noriks_pd_nastavitve() {
    return array(
        'pas'     => 'Europe/Ljubljana', // menjava ob polnoci po Ljubljani na vseh trgih
        'konec'   => '2027-01-08', // od tega dne obvestila ni vec
        'razpored' => array(       // od (vkljucno, 00:00) => besedilo
            array( '2026-12-17', '🎄 Naročite do ponedeljka, 21. 12., za dostavo pred božičem.' ),
            array( '2026-12-22', '🎄 Naročite do ponedeljka, 28. 12., za dostavo pred novim letom.' ),
            array( '2026-12-29', 'Naročila, oddana zdaj, bodo dostavljena do novega leta ali od 4. 1. dalje.' ),
            array( '2026-12-30', 'Naročila, oddana zdaj, bodo dostavljena po novem letu, od 4. 1. dalje.' ),
        ),
    );
}

function noriks_praznicna_dostava() {
    $n   = noriks_pd_nastavitve();
    $dev = strpos( (string) wp_parse_url( home_url(), PHP_URL_HOST ), 'dev' ) === 0;
    ?>
    <p class="nor-pd" hidden style="color:#d0021b;font-size:14px;font-weight:700;line-height:1.4;margin:0 0 6px;"></p>
    <script data-no-optimize="1" data-no-defer="1">
    (function(){
      var n=<?php echo wp_json_encode( $n, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ); ?>, p=document.currentScript.previousElementSibling, dan='';
      try{ new Intl.DateTimeFormat('en-US',{timeZone:n.pas,year:'numeric',month:'2-digit',day:'2-digit'}).formatToParts(new Date()).forEach(function(x){ if(x.type!=='literal') dan+=x.type+':'+x.value+';'; });
        dan=/year:(\d+)/.exec(dan)[1]+'-'+/month:(\d+)/.exec(dan)[1]+'-'+/day:(\d+)/.exec(dan)[1];
      }catch(e){ return; }
      <?php if ( $dev ) : ?>
      var q=new URLSearchParams(location.search); dan=q.get('pd_datum')||dan;
      <?php endif; ?>
      var t=''; if(dan<n.konec){ n.razpored.forEach(function(r){ if(dan>=r[0]) t=r[1]; }); }
      if(t){ p.textContent=t; p.hidden=false; }
    })();
    </script>
    <?php
}
