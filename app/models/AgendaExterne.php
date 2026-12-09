
<?php

class AgendaExterne
{
    public function recupererEvenements(string $periode = '7'): array
    {
        $debut = date('Y-m-d\T00:00:00');

        switch ($periode) {
            case '3':
                $fin = date('Y-m-d\T23:59:59', strtotime('+2 days'));
                break;

            case 'month':
                $fin = date('Y-m-t\T23:59:59');
                break;

            case 'all':
                $fin = null;
                break;

            case '7':
            default:
                $fin = date('Y-m-d\T23:59:59', strtotime('+6 days'));
                break;
        }

        $where = 'firstdate_begin >= "' . $debut . '"';

        if ($fin !== null) {
            $where .= ' AND firstdate_begin <= "' . $fin . '"';
        }

        $where .= ' AND location_city = "Bordeaux"';

        $parametres = [
            'where' => $where,
            'order_by' => 'firstdate_begin',
            'limit' => 100
        ];

        $url = 'https://datahub.bordeaux-metropole.fr/api/explore/v2.1/catalog/datasets/met_agenda/records';
        $url .= '?' . http_build_query($parametres);

        $contexte = stream_context_create([
            'http' => [
                'method' => 'GET',
                'timeout' => 10,
                'header' => "Accept: application/json\r\n"
            ]
        ]);

        $reponse = @file_get_contents($url, false, $contexte);

        if ($reponse === false) {
            return [];
        }

        $donnees = json_decode($reponse, true);

        if (!isset($donnees['results']) || !is_array($donnees['results'])) {
            return [];
        }

        return $donnees['results'];
    }
}
