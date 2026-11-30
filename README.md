# Pràctica prjF1 — Gestió d'articles amb login i registre

Aplicació en PHP (XAMPP + MySQL/MariaDB) amb estructura MVC senzilla.
Els usuaris poden registrar-se, iniciar sessió i gestionar **només els seus articles**.
Qualsevol visitant (anònim) pot veure el llistat, però no pot crear, modificar ni esborrar res.

---

## 1. Estructura del projecte

```
prjF1/
├── index.php                  Llistat d'articles (pàgina principal)
├── config/
│   ├── config.php             Defineix BASE_URL
│   ├── sessio.php             Sessió pròpia del projecte (iniciar / tancar)
│   └── Connexio.php           Connexió a la base de dades (PDO)
├── controladors/
│   ├── ArticleController.php  Llistat i CRUD d'articles
│   ├── UserController.php     Lògica de registre i login
│   ├── comprovacions.php      Validacions (nickname, email, contrasenya...)
│   ├── registerController.php Punt d'entrada del formulari de registre
│   ├── loginController.php    Punt d'entrada del formulari de login
│   └── logoutController.php   Tanca la sessió
├── models/
│   ├── Article.php            Consultes SQL dels articles
│   └── User.php               Consultes SQL dels usuaris
├── vistes/
│   ├── articles/              articles.php, main.php, resultat.php
│   └── user/                  login.php, register.php, registerCorrecte.php
└── css/styles.css
```

**Per què MVC?** Separar responsabilitats fa el codi més fàcil d'entendre i de canviar:
els **models** només parlen amb la base de dades, els **controladors** decideixen què
fer i les **vistes** només mostren HTML.

---

## 2. Rutes: `BASE_URL` i `__DIR__`

- `__DIR__` s'usa per als `require` (rutes de **fitxers** al disc). Així funcionen
  des de qualsevol carpeta.
- `BASE_URL` (a `config/config.php`) s'usa per a **URL**: enllaços, formularis,
  redireccions i cookies. Es calcula sola a partir de la carpeta del projecte, de manera
  que no cal tocar res si es canvia el nom de la carpeta.

**Motiu:** els navegadors i PHP veuen les rutes de manera diferent. Separar-les evita els
errors de "fitxer no trobat" quan s'entra des de pàgines que estan en carpetes diferents.

---

## 3. Registre

Camps: nickname, email, contrasenya i repetir contrasenya.

- **Nickname:** obligatori, només lletres, números i `_` (sense `@`, perquè al login
  es distingeix entre nickname i email pel símbol `@`). Ha de ser únic.
- **Email:** obligatori, amb format vàlid i únic.
- **Contrasenya:** entre 8 i 72 caràcters, amb majúscula, minúscula, número i símbol.
  S'ha d'escriure **dues vegades** i han de coincidir.
- **Contrasenya xifrada:** es guarda amb `password_hash()`. Mai es guarda en text pla.
- **Si hi ha errors**, el formulari es torna a mostrar amb els errors i **conserva el
  nickname i l'email** escrits. La contrasenya **no** es torna a omplir mai, per seguretat.
- **Usuari o email repetit:** es comprova abans d'inserir i, a més, es controla l'error
  de clau duplicada de la base de dades (per si dos usuaris es registren alhora).

**Motiu del `password_hash`:** si algú aconsegueix la base de dades no pot llegir les
contrasenyes. `password_hash` afegeix una "sal" aleatòria i és lent a propòsit.

---

## 4. Login i logout

- Es pot entrar amb **nickname o email**.
- Si les dades són incorrectes, es mostra sempre el mateix missatge genèric
  ("Credencials incorrectes"), sense dir si ha fallat l'usuari o la contrasenya.
  Així no es pot descobrir quins usuaris existeixen.
- Si l'usuari no existeix, igualment es fa una comprovació de contrasenya falsa, perquè
  la resposta trigui el mateix i no es pugui deduir res pel temps.
- En entrar bé, s'executa `session_regenerate_id(true)` per evitar el robatori de sessió
  (*session fixation*).
- **Logout:** es fa amb un botó dins d'un formulari `POST`, no amb un enllaç. Així una
  altra pàgina no et pot tancar la sessió sense que ho vulguis.

---

## 5. Sessions i cookies: què fem servir i per què

| Què guardem | On | Per què |
|---|---|---|
| Qui ets (`user_id`, `user_nickname`) | **Sessió** | És informació sensible. A la sessió les dades es queden al servidor i el navegador només té un identificador. Si es guardés en una cookie, l'usuari la podria modificar. |
| Missatges d'un sol ús (errors, dades del formulari, avís de sessió caducada) | **Sessió** | Es llegeixen una vegada i s'esborren (*flash*). Permeten fer *redirect* sense perdre el missatge. |
| Quants articles per pàgina vol veure l'usuari | **Cookie** (30 dies) | És només una preferència visual. No és sensible i ha de durar molt més que la sessió. |

### Sessió pròpia (`config/sessio.php`)

Tots els fitxers criden `iniciarSessio()` en comptes de `session_start()`. Així tota
l'aplicació té **la mateixa configuració**, encara que hi hagi diversos punts d'entrada
(`index.php`, `loginController.php`, `registerController.php`...).

- **Nom propi** (`PRJF1SESSID`) i cookie només per a la carpeta d'aquest projecte:
  així no es barreja amb altres projectes que hi hagi a `localhost`.
- **Carpeta pròpia** per als fitxers de sessió: un altre projecte no pot esborrar-los.
- **Caducitat de 40 minuts d'inactivitat:** cada petició renova el temps. Si passen més
  de 40 minuts sense activitat, es tanca la sessió i es mostra un avís. A més, s'ajusta
  `gc_maxlifetime`, perquè per defecte PHP pot esborrar sessions als 24 minuts.
- **Seguretat de la cookie de sessió:** `httponly` (JavaScript no la pot llegir),
  `samesite=Lax` i `use_only_cookies`.

### Cookie de preferència (articles per pàgina)

Cada visitant té la seva **pròpia cookie**: `articlesPerPagina_<id>` per als usuaris
i `articlesPerPagina_anonim` per als anònims. Així, si l'usuari 1 tria 15, l'usuari 2
tria 10 i l'anònim tria 5, cada un manté la seva elecció durant 30 dies, encara que
comparteixin el mateix navegador.

El valor de la cookie es **valida** en llegir-lo (només s'accepta `all`, `5`, `10` o
`15`), perquè l'usuari la pot editar. Encara que la modifiqués, només canviaria quants
articles veu per pàgina, mai quins articles veu: això ho decideix la sessió.

---

## 6. Articles: qui pot fer què

| Visitant | Llistat | Crear / modificar / esborrar / consultar |
|---|---|---|
| Anònim | Veu **tots** els articles (només lectura) | No. És redirigit al login |
| Usuari validat | Veu **només els seus** | Només sobre els seus articles |

- Cada article té l'autor (`id_user`) i el llistat mostra el **nickname** de l'autor
  (consulta amb `JOIN` a la taula `users`).
- **L'`id_user` surt sempre de la sessió, mai del formulari.** Si vingués del formulari,
  qualsevol usuari el podria canviar.
- **Propietat comprovada a la consulta SQL:** `UPDATE`, `DELETE` i `SELECT` d'un article
  inclouen `AND id_user = :id_user`. Si algú prova amb l'ID d'un article d'un altre,
  no afecta cap fila i el missatge és el mateix que si l'ID no existís.
- La comprovació de login es fa al **controlador i a `index.php`**, no només amagant
  botons a la vista: si algú escriu la URL a mà, també queda protegit.
- La paginació i el recompte d'articles també filtren per usuari.

---

## 7. Seguretat i bones pràctiques

- **PDO amb consultes preparades** a totes les consultes: evita la injecció SQL.
- **`htmlspecialchars`** a tot el que es mostra: evita injecció de codi (XSS).
- **Patró Post/Redirect/Get:** després d'un formulari sempre es fa `redirect`, així si
  l'usuari refresca la pàgina no es torna a enviar el formulari.
- **Validació al servidor** (els formularis tenen `novalidate` per mostrar els nostres
  propis missatges). La validació del navegador es pot saltar, la del servidor no.

---

## 8. Base de dades

Base de dades `prjf1_uriel_presas`:

- `users`: `id`, `nickname` (únic), `email` (únic), `password` (hash), i camps
  addicionals no utilitzats encara (`fullname`, `image_pfp`, `reset_token`,
  `reset_token_expire`, `remember_me_token`, `social_provider`, `admin`).
- `articles`: `id`, `titol`, `cos`, `id_user` (clau forana cap a `users`,
  amb `ON DELETE CASCADE`: si s'esborra un usuari, s'esborren els seus articles).
