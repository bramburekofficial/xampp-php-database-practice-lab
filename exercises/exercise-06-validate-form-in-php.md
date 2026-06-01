# Cvičení 6: Přidej PHP validaci formuláře

## Cíl

Doplnit serverovou validaci povinných polí, e-mailu a consent checkboxu.

## Proč to děláme

HTML required a JavaScript jsou užitečné pro pohodlí, ale uživatel je může obejít. Serverová validace v PHP rozhoduje, jestli se data opravdu smějí uložit.

## Co se naučíš

- jak vytvořit pole chyb
- jak používat trim před kontrolou prázdných hodnot
- jak kontrolovat required fields, tedy povinná pole
- jak použít empty checks pro jednoduchou kontrolu prázdna
- jak použít filter_var pro e-mail
- proč validujeme consent checkbox na serveru
- proč chyby vypisujeme bezpečně pomocí htmlspecialchars

## Soubory, kterých se to týká

- submit.php
- practice-form.php
- docs/THEORY.md
- pages/theory.php
- pages/theory-check.php

## Kroky krok za krokem

1. V submit.php vytvoř pole pro chyby, například errors.
2. Před validací ořízni textové hodnoty pomocí trim.
3. Zkontroluj povinná pole: name, email, service, message a consent.
4. Pro každé povinné textové pole udělej empty check, tedy kontrolu, jestli po trim nezůstalo prázdné.
5. E-mail zkontroluj pomocí filter_var a pravidla pro validaci e-mailu.
6. Consent checkbox zkontroluj zvlášť, protože nezaškrtnutý checkbox nemusí v $_POST existovat.
7. Každou chybu přidej do pole chyb jako krátkou českou zprávu.
8. Pokud existují chyby, zobraz je uživateli bezpečně pomocí htmlspecialchars.
9. Pokud chyby existují, nepokračuj k PDO ani INSERT části.

## Jak to otestovat

- Odešli prázdný formulář.
- Odešli formulář se špatným e-mailem.
- Odešli formulář bez consent checkboxu.
- Odešli formulář, kde je povinné pole vyplněné jen mezerami.
- Odešli validní formulář a ověř, že projde k další části kódu.
- Ověř, že nevalidní formulář nevytvoří žádný záznam v databázi.

## Kritéria hotovo

- povinná pole se validují na serveru
- trim se používá před kontrolou prázdných textů
- e-mail se validuje přes filter_var
- consent se validuje přes PHP
- chyby se sbírají do pole
- chybové výpisy jsou bezpečné pro HTML
- neplatná data se neukládají do DB

## Co má být v pull requestu

- popis validačních pravidel
- screenshot nebo popis testu s neplatnými daty
- odpověď, proč nestačí HTML required
- potvrzení, že invalidní formulář nevkládá řádek do DB

## Časté chyby

- validace je jen v JavaScriptu
- filter_var se nepoužije pro e-mail
- trim chybí a mezery projdou jako hodnota
- consent checkbox se nevaliduje
- chyby se nesbírají do pole, ale kód se hned rozpadne na mnoho if bloků
- chybový výpis nepoužívá htmlspecialchars
- kód ukládá data i při chybách

## Jak to mentor ověří

- otestuje prázdný formulář
- otestuje špatný e-mail
- otestuje nezaškrtnutý consent
- otestuje povinné pole vyplněné pouze mezerami
- zkontroluje, že validace běží před databází
- zkontroluje, že nevalidní formulář nevytvoří DB řádek

## Nápověda a pseudokód

- Pseudokód: vytvoř pole errors.
- Pseudokód: pro každé povinné pole ověř, jestli po trim není prázdné.
- Pseudokód: když errors není prázdné, vypiš chyby a nepokračuj k databázi.
- Pseudokód: při výpisu chyb použij htmlspecialchars.

## Užitečné odkazy

- [Teorie](../pages/theory.php)
- [Kontrolní otázky](../pages/theory-check.php)
- [Poptávkový formulář](../practice-form.php)
