<?php
namespace App\Routes;

use App\Controllers\HtmlController;

class Web
{
    public function menu(): void
    {
        $html = (new HtmlController())->menu();
        echo $html;
    }
}

?>