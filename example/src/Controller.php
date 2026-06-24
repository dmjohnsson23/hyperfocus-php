<?php
namespace Example;

use Override;
use DMJohnson\Hyperfocus\Controller as HyperfocusController;
use DMJohnson\Hyperfocus\Mixins\GenericJson;
use DMJohnson\Hyperfocus\Mixins\GuzzleForPsr7;
use DMJohnson\Hyperfocus\Mixins\SlimForRouting;
use DMJohnson\Hyperfocus\Mixins\SlimTwigViewForHtmlRendering;

abstract class Controller extends HyperfocusController{
    // These mixins provide the majority of the integration glue we need
    use GuzzleForPsr7;
    use SlimForRouting;
    use SlimTwigViewForHtmlRendering;
    use GenericJson;

    #[Override]
    protected function getTemplateName(){
        // We're mapping twig paths to class paths so templates can live next to controllers
        return str_replace('\\', '/', substr(get_called_class(), 8)).'.twig';
    }

    #[Override]
    protected function getErrorTemplateName(int $statusCode){
        // We'll provide  custom templates for some statuses
        if (in_array($statusCode, [404])){
            return "Web/Error/Error$statusCode.twig";
        }
        // And a fallback for all the others
        return "Web/Error/GenericError.twig";
    }
}