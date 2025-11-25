<?php

namespace VertexCore\BarcodeCsvLabels;

use Illuminate\Support\ServiceProvider;

class BarcodeCsvLabelsServiceProvider extends ServiceProvider
{
    public function boot()
    {
        // publish config (optional)
        $this->publishes([
            __DIR__ . '/../config/label.php' => config_path('barcode_labels.php')
        ], 'config');

        // package routes and views
        $this->loadRoutesFrom(__DIR__ . '/../routes/web.php');
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'barcodecsvlabels');
    }

    public function register()
    {
        // merge default config so package works without publishing
        $this->mergeConfigFrom(__DIR__ . '/../config/label.php', 'barcode_labels');
    }
}
