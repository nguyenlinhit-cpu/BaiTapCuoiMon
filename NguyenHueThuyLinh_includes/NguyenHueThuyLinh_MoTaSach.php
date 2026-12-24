<?php

function locMoTaSach(string $html, string $gocWebsite): string
{
    $dom = new DOMDocument();
    $dom->loadHTML('<meta charset="utf-8"><body>' . $html . '</body>', LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);

    $theHopLe = ['p', 'br', 'strong', 'b', 'em', 'i', 'u', 's', 'sub', 'sup', 'ul', 'ol', 'li', 'blockquote', 'h2', 'h3', 'h4', 'hr'];
    $thuMucAnh = $gocWebsite . '/Uploads/Buoi5/';
    $ketQua = new DOMDocument('1.0', 'UTF-8');
    $noiDung = $ketQua->createElement('div');
    $locCacNut = function (DOMNode $goc, DOMNode $dich) use (&$locCacNut, $ketQua, $theHopLe, $thuMucAnh): void {
        foreach ($goc->childNodes as $nut) {
            if ($nut instanceof DOMText) {
                $dich->appendChild($ketQua->createTextNode($nut->data));
                continue;
            }
            if (!$nut instanceof DOMElement) {
                continue;
            }

            $the = $nut->tagName;
            if (in_array($the, ['script', 'style', 'iframe', 'object', 'svg', 'math', 'template'], true)) {
                continue;
            }
            if ($the === 'img') {
                $url = parse_url($nut->getAttribute('src'), PHP_URL_PATH) ?: '';
                if (!str_starts_with($url, $thuMucAnh) && !str_starts_with($url, 'Uploads/Buoi5/')) {
                    continue;
                }
                $ten = basename($url);
                $tep = rawurldecode($ten);
                if (!preg_match('/\A[\pL\pN _()\-.]+\.(jpe?g|png|gif|webp)\z/iu', $tep) ||
                    !in_array($url, [$thuMucAnh . $ten, 'Uploads/Buoi5/' . $ten], true)) {
                    continue;
                }
                $anh = $ketQua->createElement('img');
                $anh->setAttribute('src', 'Uploads/Buoi5/' . rawurlencode($tep));
                $anh->setAttribute('alt', $nut->getAttribute('alt'));
                $dich->appendChild($anh);
                continue;
            }
            if (!in_array($the, $theHopLe, true)) {
                $locCacNut($nut, $dich);
                continue;
            }
            $theMoi = $ketQua->createElement($the);
            $dich->appendChild($theMoi);
            $locCacNut($nut, $theMoi);
        }
    };
    $locCacNut($dom->getElementsByTagName('body')->item(0), $noiDung);

    $htmlSach = '';
    foreach ($noiDung->childNodes as $nut) {
        $htmlSach .= $ketQua->saveHTML($nut);
    }
    return $htmlSach;
}
