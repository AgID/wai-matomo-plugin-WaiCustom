<?php

return [
    // disable some diagnostics for performance reasons
    'diagnostics.disabled'  => \Piwik\DI::add([
        \Piwik\DI::get('Piwik\Plugins\Diagnostics\Diagnostic\ReportInformational')
    ]),
];
