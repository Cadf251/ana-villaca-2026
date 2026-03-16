<?php

function href(string $to = ""): string {
  return $_ENV["HOST_BASE"] . $to;
}

function whatsappLink(?string $number = null, string $text = ""):string {
  $number = $number ?? $_ENV["WHATSAPP_NUMBER"];
  $encodedText = urlencode($text);
  return "https://wa.me/$number?text=$encodedText";
}

function whatsappPlaceholder(): string {
  return placeholder("WHATSAPP");
}

function telLink(): string {
  return "tel:" . $_ENV["TEL_NUMBER"] ?? "#";
}

function telPlaceholder(): string {
  return placeholder("TEL"); 
}

function emailPlaceholder():string {
  return $_ENV["EMAIL"] ?? "#";
}

function emailLink():string {
  return "mailto:" . $_ENV["EMAIL"] ?? "#";
}

function social(string $key) {
  return $_ENV[$key . "_LINK"] ?? "#";  
}

function placeholder(string $key) {
  return $_ENV[$key . "_PLACEHOLDER"] ?? "#";  
}

function igLink(): string {
  return social("IG");
}

function igPlaceholder(): string {
  return placeholder('IG');
}

function fbLink(): string {
  return social("FB");
}

function fbPlaceholder(): string {
  return placeholder('FB');
}

function ytLink(): string {
  return social("YT");
}

function linkdinLink(): string {
  return social("LINKEDIN");
}

function linkedinPlaceholder():string {
  return placeholder("LINKEDIN");
}