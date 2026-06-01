# Cvičení 4: Připrav HTML formulář s metodou POST

## Cíl

Zkontrolovat HTML formulář, jeho metodu POST, action submit.php a správné názvy polí.

## Proč to děláme

PHP v submit.php najde hodnoty podle name atributů. Pokud má formulář špatnou metodu nebo špatné názvy polí, server nedostane data tak, jak očekává.

## Co se naučíš

- co znamená method="POST"
- co znamená action="submit.php"
- proč input potřebuje name atribut
- jak souvisí HTML formulář a $_POST v PHP

## Soubory, kterých se to týká

- practice-form.php
- submit.php
- pages/php-form-flow.php
- docs/PHP-FORM-FLOW.md

## Kroky krok za krokem

1. Otevři practice-form.php.
2. Najdi tag form.
3. Zkontroluj, že formulář používá method="POST".
4. Zkontroluj, že action míří na submit.php.
5. Zkontroluj pole name, email, phone, service, message a consent.
6. Otevři formulář přes localhost a odešli testovací hodnoty.
7. Podívej se, že se otevře submit.php se starter zprávou.

## Jak to otestovat

- Formulář se otevře na lokální URL.
- Po kliknutí na Odeslat se načte submit.php.
- submit.php pozná POST request a zobrazí placeholder zprávu.
- Povinná pole jsou ve formuláři označená.

## Kritéria hotovo

- formulář používá POST
- formulář posílá na submit.php
- name atributy odpovídají budoucím klíčům v $_POST
- trainee ví, proč phone může být nepovinný

## Co má být v pull requestu

- screenshot formuláře
- seznam polí, která formulář odesílá
- vysvětlení, proč je name atribut důležitý

## Časté chyby

- formulář má method GET
- action míří na špatný soubor
- input má id, ale chybí mu name
- checkbox consent se neřeší, když není zaškrtnutý

## Jak to mentor ověří

- zkontroluje HTML formuláře
- nechá trainee ukázat method, action a name
- odešle formulář a sleduje submit.php
- zeptá se, co bude v $_POST

## Užitečné odkazy

- [Poptávkový formulář](../practice-form.php)
- [Flow formuláře](../pages/php-form-flow.php)
