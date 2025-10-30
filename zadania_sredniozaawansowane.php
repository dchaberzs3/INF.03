<?php

// Poziom: Średnio zaawansowany

// Zadanie 1: Posortuj tablicę liczb w porządku rosnącym.
$liczby = [5, 2, 8, 1, 9, 4];
sort($liczby);
print_r($liczby);

// Zadanie 2: Posortuj tablicę asocjacyjną według wartości.
$oceny = ["Ania" => 4, "Bartek" => 5, "Kasia" => 3];
asort($oceny);
print_r($oceny);

// Zadanie 3: Posortuj tablicę asocjacyjną według kluczy.
ksort($oceny);
print_r($oceny);

// Zadanie 4: Odwróć kolejność elementów w tablicy $liczby.
$odwrocone_liczby = array_reverse($liczby);
print_r($odwrocone_liczby);

// Zadanie 5: Wybierz z tablicy $liczby tylko parzyste wartości.
$parzyste = array_filter($liczby, function($liczba) {
    return $liczba % 2 == 0;
});
print_r($parzyste);

// Zadanie 6: Podnieś każdą liczbę w tablicy $liczby do kwadratu.
$kwadraty = array_map(function($liczba) {
    return $liczba * $liczba;
}, $liczby);
print_r($kwadraty);

// Zadanie 7: Utwórz tablicę wielowymiarową przechowującą dane 3 studentów (imię, wiek, średnia).
$studenci = [
    ["imię" => "Anna", "wiek" => 21, "średnia" => 4.5],
    ["imię" => "Piotr", "wiek" => 23, "średnia" => 4.1],
    ["imię" => "Marta", "wiek" => 22, "średnia" => 4.9]
];
print_r($studenci);

// Zadanie 8: Wypisz imię i średnią drugiego studenta.
echo "Imię: " . $studenci[1]["imię"] . ", Średnia: " . $studenci[1]["średnia"];

// Zadanie 9: Znajdź unikalne wartości w tablicy.
$kolory = ["czerwony", "zielony", "niebieski", "czerwony", "zielony"];
$unikalne_kolory = array_unique($kolory);
print_r($unikalne_kolory);

// Zadanie 10: Usuń element "niebieski" z tablicy $kolory.
$klucz = array_search("niebieski", $kolory);
if ($klucz !== false) {
    unset($kolory[$klucz]);
}
print_r($kolory);

// Zadanie 11: Oblicz iloczyn wszystkich elementów w tablicy [1, 2, 3, 4, 5].
$liczby_do_iloczynu = [1, 2, 3, 4, 5];
$iloczyn = array_product($liczby_do_iloczynu);
echo $iloczyn; // 120

// Zadanie 12: Wybierz losowy owoc z tablicy.
$owoce = ["jabłko", "banan", "pomarańcza", "winogrona", "mango"];
$losowy_klucz = array_rand($owoce);
echo $owoce[$losowy_klucz];

// Zadanie 13: Sprawdź, czy klucz "wiek" istnieje w tablicy asocjacyjnej.
$osoba = ["imię" => "Jan", "nazwisko" => "Kowalski"];
if (array_key_exists("wiek", $osoba)) {
    echo "Klucz 'wiek' istnieje.\n";
} else {
    echo "Klucz 'wiek' nie istnieje.\n";
}

// Zadanie 14: Wyciągnij kolumnę "imię" z tablicy studentów.
$imiona_studentow = array_column($studenci, "imię");
print_r($imiona_studentow);

// Zadanie 15: Złącz elementy tablicy $owoce w jeden ciąg znaków, używając " | " jako separatora.
$string_z_separatorem = implode(" | ", $owoce);
echo $string_z_separatorem;

?>