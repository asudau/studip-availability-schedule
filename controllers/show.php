<?php

/**
 * Keeps old links working: versions up to 0.3 served the plan at plugins.php/availschedule/show.
 * Redirects to the current page; access is checked there.
 */
class ShowController extends PluginController
{
    public function index_action()
    {
        $params = array_filter([
            'semester_id' => Request::option('semester_id'),
        ]);
        $this->redirect($this->url_for('schedule', $params));
    }
}
