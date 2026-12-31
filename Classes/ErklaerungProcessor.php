<?php

declare(strict_types=1);

namespace Bfsgradar\Barrierefreiheitserklaerung;

use TYPO3\CMS\Core\Service\FlexFormService;
use TYPO3\CMS\Frontend\ContentObject\ContentObjectRenderer;
use TYPO3\CMS\Frontend\ContentObject\DataProcessorInterface;

/** Bereitet die Angaben aus dem Inhaltselement für das Template auf. */
final class ErklaerungProcessor implements DataProcessorInterface
{
    public function __construct(private readonly FlexFormService $flexForm)
    {
    }

    public function process(ContentObjectRenderer $cObj, array $contentObjectConfiguration, array $processorConfiguration, array $processedData): array
    {
        $zeile = $processedData['data'];
        $roh = $this->flexForm->convertFlexFormContentToArray((string) ($zeile['pi_flexform'] ?? ''));
        $text = static fn (string $feld): string => trim((string) ($roh[$feld] ?? ''));

        $land = \in_array($text('land'), ['at', 'bund', 'oeffentlich'], true) ? $text('land') : 'de';
        $oeffentlich = $land === 'bund' || $land === 'oeffentlich';
        $pflichten = ['website', 'unternehmen', 'anschrift', 'email', ...match ($land) {
            'bund' => ['methode', 'datum'],
            'oeffentlich' => ['methode', 'datum', 'grundlage', 'durchsetzung', 'durchsetzung_url'],
            default => ['leistung'],
        }];

        // Fehlt eine Pflichtangabe, erscheint gar keine Erklärung statt einer unvollständigen.
        foreach ($pflichten as $pflicht) {
            if ($text($pflicht) === '') {
                return $processedData;
            }
        }

        $liste = static fn (string $feld): array => array_values(array_filter(array_map(trim(...), preg_split('/\R/u', $text($feld)) ?: []), static fn (string $b): bool => $b !== ''));
        $barrieren = $liste('barrieren');
        $belastung = $oeffentlich ? $liste('belastung') : [];
        $ausserhalb = $oeffentlich ? $liste('ausserhalb') : [];
        $luecken = $barrieren !== [] || $belastung !== [] || $ausserhalb !== [];
        $stand = \in_array($text('stand'), ['voll', 'nicht'], true) ? $text('stand') : 'teil';
        // „Vollständig vereinbar“ und eine Liste bekannter Barrieren widersprechen sich.
        if ($stand === 'voll' && $luecken) {
            $stand = 'teil';
        }
        // Öffentliche Stellen müssen die nicht barrierefreien Teile benennen (§ 12b Abs. 2 Nr. 1 BGG).
        if ($oeffentlich && $stand !== 'voll' && !$luecken) {
            return $processedData;
        }
        // Der Link zum Durchsetzungsverfahren ist Pflicht, andere Schemata als http(s) sind keiner.
        if ($land === 'oeffentlich' && preg_match('~^https?://[^\s/]+~i', $text('durchsetzung_url')) !== 1) {
            return $processedData;
        }

        $processedData['erklaerung'] = [
            'website' => $text('website'),
            'unternehmen' => $text('unternehmen'),
            'anschrift' => $text('anschrift'),
            'email' => $text('email'),
            'telefon' => $text('telefon'),
            'leistung' => $text('leistung'),
            'umsetzung' => $text('umsetzung'),
            'land' => $land,
            'oeffentlich' => $oeffentlich,
            'stand' => $stand,
            'barrieren' => $barrieren,
            'belastung' => $belastung,
            'ausserhalb' => $ausserhalb,
            'luecken' => $luecken,
            'alternativen' => $text('alternativen'),
            'grundlage' => $text('grundlage'),
            'bewertung' => $text('bewertung') === 'dritte' ? 'dritte' : 'selbst',
            'methode' => $text('methode'),
            'geprueft' => (int) $text('geprueft'),
            'durchsetzung' => $text('durchsetzung'),
            'durchsetzungUrl' => $land === 'bund' ? 'https://www.schlichtungsstelle-bgg.de/' : $text('durchsetzung_url'),
            'datum' => (int) $text('datum'),
            'hinweis' => (bool) $text('hinweis'),
        ];
        $processedData['stufe'] = $this->stufe($zeile);
        $processedData['unterstufe'] = min(6, $processedData['stufe'] + 1);

        return $processedData;
    }

    /** Überschriften der Abschnitte: eine Ebene unter der Überschrift des Elements. */
    private function stufe(array $zeile): int
    {
        $typ = (int) ($zeile['header_layout'] ?? 0);
        if (trim((string) ($zeile['header'] ?? '')) === '' || $typ === 100) {
            return 2;
        }

        return min(6, ($typ === 0 ? 2 : $typ) + 1);
    }
}
