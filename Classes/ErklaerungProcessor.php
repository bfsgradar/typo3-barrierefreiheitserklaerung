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

        // Fehlt eine Pflichtangabe, erscheint gar keine Erklärung statt einer unvollständigen.
        foreach (['website', 'unternehmen', 'anschrift', 'email', 'leistung'] as $pflicht) {
            if ($text($pflicht) === '') {
                return $processedData;
            }
        }

        $barrieren = array_values(array_filter(array_map(trim(...), preg_split('/\R/u', $text('barrieren')) ?: []), static fn (string $b): bool => $b !== ''));
        $stand = \in_array($text('stand'), ['voll', 'nicht'], true) ? $text('stand') : 'teil';
        // „Vollständig vereinbar“ und eine Liste bekannter Barrieren widersprechen sich.
        if ($stand === 'voll' && $barrieren !== []) {
            $stand = 'teil';
        }

        $processedData['erklaerung'] = [
            'website' => $text('website'),
            'unternehmen' => $text('unternehmen'),
            'anschrift' => $text('anschrift'),
            'email' => $text('email'),
            'telefon' => $text('telefon'),
            'leistung' => $text('leistung'),
            'umsetzung' => $text('umsetzung'),
            'land' => $text('land') === 'at' ? 'at' : 'de',
            'stand' => $stand,
            'barrieren' => $barrieren,
            'datum' => (int) $text('datum'),
            'hinweis' => (bool) $text('hinweis'),
        ];
        $processedData['stufe'] = $this->stufe($zeile);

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
