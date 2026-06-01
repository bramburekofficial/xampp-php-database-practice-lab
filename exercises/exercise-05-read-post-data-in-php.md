# Cvičení 5: Načti data z formuláře v PHP

## Cíl

V submit.php načíst hodnoty z $_POST a připravit je pro validaci.

## Proč to děláme

PHP musí nejdřív bezpečně získat data z requestu. Teprve potom může rozhodnout, jestli jsou data platná a jestli se smí uložit.

## Co se naučíš

- co je superglobální pole $_POST
- jak číst hodnoty podle name atributů
- proč používat trim
- proč checkbox nemusí být v $_POST, když není zaškrtnutý

## Soubory, kterých se to týká

- submit.php
- practice-form.php
- docs/PHP-FORM-FLOW.md
- pages/php-form-flow.php

## Kroky krok za krokem

1. Otevři submit.php.
2. Nejdřív ověř, že request method je POST.
3. Načti name, email, phone, service a message z $_POST.
4. Použij trim pro textové hodnoty.
5. Consent načti opatrně, protože nezaškrtnutý checkbox nemusí přijít vůbec.
6. Dočasně si můžeš vypsat bezpečný debug, ale před PR ho ukliď nebo vysvětli.
7. Ještě nepřidávej INSERT do databáze.

## Jak to otestovat

- Odešli formulář s vyplněnými hodnotami.
- Zkontroluj, že submit.php rozpozná POST request.
- Ověř, že názvy v $_POST odpovídají name atributům z formuláře.
- Zkus odeslat formulář bez consent a všimni si, jak se checkbox chová.

## Kritéria hotovo

- submit.php čte hodnoty z $_POST
- textové hodnoty se ořezávají přes trim
- kód nepadá, když consent chybí
- zatím se nic neukládá do databáze

## Co má být v pull requestu

- popis, jaká pole submit.php čte
- vysvětlení, proč používáš trim
- poznámka, jak řešíš nezaškrtnutý consent

## Časté chyby

- překlep v klíči $_POST
- použití id místo name
- kód očekává consent vždy, i když checkbox není zaškrtnutý
- trainee začne ukládat do databáze před validací

## Jak to mentor ověří

- porovná name atributy ve formuláři s klíči v $_POST
- zeptá se, proč trim pomáhá
- zkusí odeslat formulář bez consent
- ověří, že ještě není hotový finální INSERT bez validace

## Užitečné odkazy

- [Flow formuláře](../pages/php-form-flow.php)
- [Poptávkový formulář](../practice-form.php)
