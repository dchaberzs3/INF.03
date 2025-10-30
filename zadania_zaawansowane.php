<?php

// Poziom: Zaawansowany

// Zadanie 1: Posortuj tablicę wielowymiarową (użytkownicy) według wieku.
$uzytkownicy = [
    ["imię" => "Anna", "wiek" => 28],
    ["imię" => "Piotr", "wiek" => 21],
    ["imię" => "Marta", "wiek" => 35]
];
usort($uzytkownicy, function($a, $b) {
    return $a['wiek'] <=> $b['wiek']; // Operator statku kosmicznego (od PHP 7)
});
print_r($uzytkownicy);

// Zadanie 2: Pogrupuj produkty według kategorii.
$produkty = [
    ["nazwa" => "Laptop", "kategoria" => "Elektronika"],
    ["nazwa" => "Książka", "kategoria" => "Książki"],
    ["nazwa" => "Smartfon", "kategoria" => "Elektronika"]
];
$pogrupowane = [];
foreach ($produkty as $produkt) {
    $pogrupowane[$produkt['kategoria']][] = $produkt['nazwa'];
}
print_r($pogrupowane);

// Zadanie 3: Spłaszcz tablicę wielowymiarową do jednowymiarowej.
$zagniezdzona = [1, [2, 3], [4, [5, 6]]];
function splaszcz($tablica, &$wynik = []) {
    foreach ($tablica as $element) {
        if (is_array($element)) {
            splaszcz($element, $wynik);
        } else {
            $wynik[] = $element;
        }
    }
    return $wynik;
}
$splaszczona = splaszcz($zagniezdzona);
print_r($splaszczona);

// Zadanie 4: Znajdź iloczyn kartezjański dwóch tablic.
$zbiorA = [1, 2];
$zbiorB = ['a', 'b'];
$iloczyn_kartezjanski = [];
foreach ($zbiorA as $elA) {
    foreach ($zbiorB as $elB) {
        $iloczyn_kartezjanski[] = [$elA, $elB];
    }
}
print_r($iloczyn_kartezjanski);

// Zadanie 5: Zaimplementuj funkcję, która usuwa co n-ty element z tablicy.
function usun_co_n_ty($tablica, $n) {
    $wynik = [];
    $i = 1;
    foreach ($tablica as $element) {
        if ($i % $n !== 0) {
            $wynik[] = $element;
        }
        $i++;
    }
    return $wynik;
}
$liczby = range(1, 10);
print_r(usun_co_n_ty($liczby, 3));

// Zadanie 6: Znajdź najczęściej występujący element w tablicy.
$dane = [1, 2, 3, 2, 1, 2, 4, 5, 2];
$liczniki = array_count_values($dane);
arsort($liczniki);
$najczestszy = key($liczniki);
echo "Najczęstszy element: $najczestszy";

// Zadanie 7: Obróć tablicę (macierz) o 90 stopni zgodnie z ruchem wskazówek zegara.
$macierz = [
    [1, 2, 3],
    [4, 5, 6],
    [7, 8, 9]
];
$obrocona = [];
for ($i = 0; $i < count($macierz[0]); $i++) {
    for ($j = count($macierz) - 1; $j >= 0; $j--) {
        $obrocona[$i][] = $macierz[$j][$i];
    }
}
print_r($obrocona);

// Zadanie 8: Użyj `array_reduce`, aby znaleźć najdłuższy string w tablicy.
$slowa = ["jabłko", "pomarańcza", "banan", "kiwi"];
$najdluzsze = array_reduce($slowa, function($carry, $item) {
    return strlen($item) > strlen($carry) ? $item : $carry;
}, "");
echo "Najdłuższe słowo: $najdluzsze";

// Zadanie 9: Zastosuj funkcję do wszystkich liści w zagnieżdżonej tablicy za pomocą `array_walk_recursive`.
$dane_osobowe = ["imię" => " Jan ", "adres" => ["ulica" => " Kwiatowa ", "miasto" => " Warszawa "]];
array_walk_recursive($dane_osobowe, function(&$wartosc) {
    $wartosc = trim($wartosc);
});
print_r($dane_osobowe);

// Zadanie 10: Napisz funkcję, która przyjmuje tablicę przez referencję i podwaja każdą jej wartość.
function podwoj_wartosci(&$tablica) {
    foreach ($tablica as &$wartosc) {
        if (is_numeric($wartosc)) {
            $wartosc *= 2;
        }
    }
}
$numery = [1, 2, 3, 'a', 4];
podwoj_wartosci($numery);
print_r($numery);

// Zadanie 11: Znajdź różnicę między dwiema tablicami asocjacyjnymi, porównując klucze i wartości.
$arr1 = ["a" => 1, "b" => 2, "c" => 3];
$arr2 = ["b" => 2, "d" => 4, "a" => 5];
$roznica = array_diff_assoc($arr1, $arr2);
print_r($roznica);

// Zadanie 12: Wygeneruj wszystkie możliwe permutacje dla danej tablicy.
function permutacje($elementy) {
    if (count($elementy) <= 1) {
        yield $elementy;
    } else {
        foreach (permutacje(array_slice($elementy, 1)) as $permutacja) {
            for ($i = 0; $i < count($elementy); $i++) {
                yield array_merge(
                    array_slice($permutacja, 0, $i),
                    [$elementy[0]],
                    array_slice($permutacja, $i)
                );
            }
        }
    }
}
$litery = ['a', 'b', 'c'];
foreach (permutacje($litery) as $p) {
    print_r($p);
}

// Zadanie 13: Podziel tablicę na mniejsze kawałki (chunks) i oblicz sumę każdego z nich.
$duza_tablica = range(1, 20);
$kawalki = array_chunk($duza_tablica, 5);
$sumy_kawalkow = array_map('array_sum', $kawalki);
print_r($sumy_kawalkow);

// Zadanie 14: Zaimplementuj prosty system kolejki (FIFO) używając tablicy.
$kolejka = [];
// Dodawanie do kolejki
array_push($kolejka, "Zadanie 1");
array_push($kolejka, "Zadanie 2");
// Obsługa pierwszego elementu
$obslugiwane = array_shift($kolejka);
echo "Obsłużono: $obslugiwane\n";
print_r($kolejka);

// Zadanie 15: Utwórz tablicę asocjacyjną z dwóch tablic (jedna na klucze, druga na wartości).
$klucze = ['id', 'nazwa', 'cena'];
$wartosci = [101, 'Produkt A', 99.99];
if (count($klucze) == count($wartosci)) {
    $produkt_assoc = array_combine($klucze, $wartosci);
    print_r($produkt_assoc);
} else {
    echo "Tablice muszą mieć taką samą liczbę elementów.";
}

?>