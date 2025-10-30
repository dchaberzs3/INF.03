<?php

// Poziom: Łatwy

// Zadanie 1: Utwórz tablicę zawierającą 5 różnych owoców.
$owoce = ["jabłko", "banan", "pomarańcza", "winogrona", "mango"];
print_r($owoce);

// Zadanie 2: Wypisz drugi element z tablicy $owoce.
echo $owoce[1]; // banan

// Zadanie 3: Dodaj "truskawka" na koniec tablicy $owoce.
$owoce[] = "truskawka";
print_r($owoce);

// Zadanie 4: Utwórz tablicę asocjacyjną z danymi osoby: imię, nazwisko, wiek.
$osoba = [
    "imię" => "Jan",
    "nazwisko" => "Kowalski",
    "wiek" => 30
];
print_r($osoba);

// Zadanie 5: Wypisz wiek osoby z tablicy $osoba.
echo $osoba["wiek"]; // 30

// Zadanie 6: Zmień nazwisko w tablicy $osoba na "Nowak".
$osoba["nazwisko"] = "Nowak";
print_r($osoba);

// Zadanie 7: Oblicz liczbę elementów w tablicy $owoce.
echo count($owoce); // 6

// Zadanie 8: Użyj pętli `for`, aby wypisać wszystkie owoce z tablicy.
for ($i = 0; $i < count($owoce); $i++) {
    echo $owoce[$i] . "\n";
}

// Zadanie 9: Użyj pętli `foreach`, aby wypisać wszystkie klucze i wartości z tablicy $osoba.
foreach ($osoba as $klucz => $wartosc) {
    echo "$klucz: $wartosc\n";
}

// Zadanie 10: Sprawdź, czy "banan" znajduje się w tablicy $owoce.
if (in_array("banan", $owoce)) {
    echo "Banan jest w tablicy.\n";
} else {
    echo "Banan nie jest w tablicy.\n";
}

// Zadanie 11: Usuń ostatni element z tablicy $owoce.
array_pop($owoce);
print_r($owoce);

// Zadanie 12: Utwórz tablicę liczb od 1 do 10.
$liczby = range(1, 10);
print_r($liczby);

// Zadanie 13: Oblicz sumę wszystkich liczb w tablicy $liczby.
echo array_sum($liczby); // 55

// Zadanie 14: Połącz dwie tablicy: $owoce i ["gruszka", "ananas"].
$nowe_owoce = ["gruszka", "ananas"];
$polaczone_owoce = array_merge($owoce, $nowe_owoce);
print_r($polaczone_owoce);

// Zadanie 15: Przekształć tablicę $owoce w string, gdzie owoce są oddzielone przecinkami.
$string_owocow = implode(", ", $owoce);
echo $string_owocow;

?>