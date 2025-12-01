<p> Wyszukiwanie dat</p>
<?php  //wyszukiwanie daty
$wzorzec =
'/([0123]?\d+[-\.\/]+([01]?\d)+[-\.\/]+(\d{4})/';
$tekst = 'Sucha Beskidzka, dn 04.10.2023';
if( preg_match( $wzorzec, $tekst ) )
    echo "znaleziono datę";
else
    echo "nie znaleziono daty";<p> Wyszukiwanie wyrazu w tekście </p>
<?php
$wzorzec = '/być/';
$tekst = "być albo nie być";
if( preg_match( $wzorzec, $tekst ) )
    echo"znaleziono wzorzec";
else
    echo "nie znaleziono wzorca";
echo "znaleziono: " . preg_match_all( $tekst, $tekst );
