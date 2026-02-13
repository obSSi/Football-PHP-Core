<?php
namespace App\Controllers;

class HtmlController
{
    public function menu(): string
    {
        $items = [
            'Accueil' => '?route=accueil',
            'Championnats' => '?route=championnats',
            'Équipes' => '?route=equipes',
            'Joueurs' => '?route=joueurs',
            'Jointure (Joueurs/Équipes)' => '?route=jointure',
        ];
        $html = '<nav class="menu"><ul>';
        foreach ($items as $label => $href) {
            $html .= '<li><a href="' . $href . '">' . $label . '</a></li>';
        }
        $html .= '</ul></nav>';
        return $html;
    }
}

?>