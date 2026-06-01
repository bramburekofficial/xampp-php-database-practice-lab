# Cvičení 6: Přidej PHP validaci formuláře

## Cíl

Doplnit serverovou validaci povinných polí, e-mailu a consent checkboxu.

## Proč to děláme

HTML required a JavaScript jsou užitečné pro pohodlí, ale uživatel je může obejít. Serverová validace v PHP rozhoduje, jestli se data opravdu smějí uložit.

## Co se naučíš

- jak vytvořit pole chyb
- jak kontrolovat povinná pole
- jak použít filter_var pro e-mail
- proč validujeme consent na serveru
- proč chyby vypisujeme bezpečně

## Soubory, kterých se to týká

- submit.php
- practice-form.php
- docs/THEORY.md
- pages/theory.php
- pages/theory-check.php

## Kroky krok za krokem

1. V submit.php vytvoř pole pro chyby.
2. Zkontroluj, že name není prázdné.
3. Zkontroluj, že email není prázdný a má správný formát přes filter_var.
4. Zkontroluj, že service není prázdné.
5. Zkontroluj, že message není prázdná.
6. Zkontroluj, že consent je zaškrtnutý.
7. Pokud existují chyby, zobraz je uživateli bezpečně pomocí htmlspecialchars.
8. Pokud chyby existují, nepokračuj k databázi.

## Jak to otestovat

- Odešli prázdný formulář.
- Odešli formulář se špatným e-mailem.
- Odešli formulář bez consent checkboxu.
- Odešli validní formulář a ověř, že projde k další části kódu.

## Kritéria hotovo

- povinná pole se validují na serveru
- e-mail se validuje přes PHP
- consent se validuje přes PHP
- neplatná data se neukládají
- chybové výpisy jsou bezpečné pro HTML

## Co má být v pull requestu

- popis validačních pravidel
- screenshot nebo popis testu s neplatnými daty
- odpověď, proč nestačí HTML required

## Časté chyby

- validace je jen v JavaScriptu
- filter_var se nepoužije pro e-mail
- chybový výpis nepoužívá htmlspecialchars
- kód ukládá data i při chybách

## Jak to mentor ověří

- otestuje prázdný formulář
- otestuje špatný e-mail
- otestuje nezaškrtnutý consent
- zkontroluje, že validace běží před databází

## Užitečné odkazy

- [Teorie](../pages/theory.php)
- [Kontrolní otázky](../pages/theory-check.php)
- [Poptávkový formulář](../practice-form.php)
