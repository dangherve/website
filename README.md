# dang.ovh website v2

A lightweight bilingual personal engineering portfolio for Hervé Dang.

## Stack

- PHP
- HTML5
- CSS
- Vanilla JavaScript

No build system is required.

## Installation

Copy the contents of this directory to the web root of the PHP-enabled server.

The site expects PHP 8.x or later.

## CV files

Place the actual PDF files here:

```text
cv/en/embedded.pdf
cv/en/avionics.pdf
cv/en/uav.pdf
cv/en/devops.pdf

cv/fr/embedded.pdf
cv/fr/avionics.pdf
cv/fr/uav.pdf
cv/fr/devops.pdf
```

The selector uses:

```text
?lang=en&role=embedded
?lang=fr&role=avionics
```

## Customization

Most visible text is in:

```text
data/en.php
data/fr.php
```

Visual styling is in:

```text
assets/css/style.css
```

Small browser behavior is in:

```text
assets/js/main.js
```

## Suggested next steps

1. Replace the placeholder CV PDFs.
2. Add a real profile/aviation photograph if desired.
3. Add links to selected projects.
4. Add OpenGraph metadata and a favicon.
5. Review the public email address before deployment.
