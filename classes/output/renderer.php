<?php
namespace local_usercountrymap\output;

use plugin_renderer_base;

class renderer extends plugin_renderer_base {
    public function render_map() {
        // Render Mustache template
        return $this->render_from_template('local_usercountrymap/map', []);
    }
}
