# Cvičení 5: Načti data z formuláře v PHP

## Cíl

V submit.php načíst hodnoty z $_POST a připravit je pro validaci.

## Proč to děláme

PHP musí nejdřív bezpečně získat data z requestu. Teprve potom může rozhodnout, jestli jsou data platná a jestli se smí uložit.

## Co se naučíš

- co je superglobální pole $_POST
- jak se input name atribut mapuje na klíč v $_POST
- jaký je rozdíl mezi chybějícím polem a prázdnou hodnotou
- proč nezaškrtnutý checkbox nemusí být v $_POST vůbec
- jak si lokálně bezpečně zobrazit POST data při učení

## Soubory, kterých se to týká

- submit.php
- practice-form.php
- docs/PHP-FORM-FLOW.md
- pages/php-form-flow.php

## Kroky krok za krokem

1. Otevři practice-form.php a podívej se na name atributy jednotlivých polí.
2. Otevři submit.php a nejdřív ověř, že request method je POST.
3. Načti name, email, phone, service a message z $_POST podle stejných názvů.
4. Použij trim pro textové hodnoty, aby mezery na začátku a konci nedělaly zmatek.
5. Consent načti opatrně, protože nezaškrtnutý checkbox nemusí přijít v $_POST vůbec.
6. Rozlišuj chybějící pole a prázdnou hodnotu: chybějící pole není v poli $_POST, prázdná hodnota je typicky prázdný string.
7. Pro lokální učení si můžeš dočasně vypsat POST data, ale výpis před PR odstraň nebo jasně označ jako debug.
8. var_dump je užitečný jen lokálně při učení. Nenechávej ho jako finální uživatelský výstup.
9. Ještě nepřidávej INSERT do databáze.

## Jak to otestovat

- Odešli formulář s vyplněnými hodnotami.
- Zkontroluj, že submit.php rozpozná POST request.
- Ověř, že názvy v $_POST odpovídají name atributům z formuláře.
- Zkus odeslat formulář bez consent a všimni si, že checkbox se může chovat jinak než textové pole.
- Zkus zadat hodnotu s mezerami na začátku nebo konci a ověř, že ji trim připraví pro validaci.

## Kritéria hotovo

- submit.php čte hodnoty z $_POST
- textové hodnoty se ořezávají přes trim
- kód nepadá, když consent chybí
- trainee umí vysvětlit rozdíl mezi chybějícím polem a prázdnou hodnotou
- zatím se nic neukládá do databáze

## Co má být v pull requestu

- popis, jaká pole submit.php čte
- vysvětlení, proč používáš trim
- poznámka, jak řešíš nezaškrtnutý consent
- potvrzení, že v PR nezůstal nechtěný var_dump výpis

## Časté chyby

- překlep v klíči $_POST
- použití id místo name
- kód očekává consent vždy, i když checkbox není zaškrtnutý
- trainee zamění prázdnou hodnotu za chybějící pole
- var_dump zůstane ve finální verzi stránky
- trainee začne ukládat do databáze před validací

## Jak to mentor ověří

- porovná name atributy ve formuláři s klíči v $_POST
- zeptá se, proč trim pomáhá
- zkusí odeslat formulář bez consent
- zeptá se na rozdíl mezi chybějícím polem a prázdným stringem
- ověří, že ještě není hotový finální INSERT bez validace

## Nápověda a pseudokód

- Pseudokód: pokud request není POST, vrať uživatele na formulář.
- Pseudokód: hodnotu čti z $_POST podle stejného názvu, jaký má pole ve formuláři.
- Pseudokód: consent ber jako true jen tehdy, když dorazí očekávaná hodnota.

## Užitečné odkazy

- [Flow formuláře](../pages/php-form-flow.php)
- [Poptávkový formulář](../practice-form.php)
