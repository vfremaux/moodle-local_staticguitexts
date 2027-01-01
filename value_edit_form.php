<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Form to edit text value
 *
 * @package    local_staticguitexts
 * @author     Valery Fremaux <valery.fremaux@gmail.com>
 * @copyright  (C) 2004 onwards Valery Fremaux https://www.activeprolearn.com
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL
 */

defined('MOODLE_INTERNAL') || die();

// Abusive PSR12 rule : adds useless spaces in string concatenation.
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceBefore
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceAfter

require_once($CFG->libdir.'/formslib.php');

/**
 * Value edition form
 */
class ValueEditForm extends moodleform {
    /** @var string $key */
    private $key;

    /** @var string $editoroptions */
    public $editoroptions;

    /**
     * Standard constructor
     * @param string $key
     * @param array $customdata an array of key = values to inject in value
     */
    public function __construct($key, $customdata) {
        global $CFG;

        $this->key = $key;

        $coursecontext = context_course::instance(SITEID);
        $maxfiles = 99;
        $maxbytes = $CFG->maxbytes;
        $this->editoroptions = [
            'trusttext' => true,
            'subdirs' => false,
            'maxfiles' => $maxfiles,
            'maxbytes' => $maxbytes,
            'context' => $coursecontext,
        ];
        parent::__construct(null, $customdata);
    }

    /**
     * Form definition
     */
    public function definition() {

        $mform = & $this->_form;

        $mform->addElement('hidden', 'key');
        $mform->setType('key', PARAM_TEXT);
        $mform->addElement('hidden', 'from');
        $mform->setType('from', PARAM_URL);

        $keystr = $this->key;
        if (preg_match('/^\[.*\]$/', $keystr)) {
            $keystr = get_string($this->key, 'local_staticguitexts');
        }

        $mform->addElement('static', 'statickey', get_string('statickey', 'local_staticguitexts'), $keystr);
        $url = $this->_customdata['fromurl'];
        $mform->addElement('static', 'originurl', get_string('originurl', 'local_staticguitexts'), $url);
        $mform->addElement('editor', 'value', '', ['cols' => 60], $this->editoroptions);

        $mform->addElement('submit', 'go', get_string('update'));
    }

    /**
     * Load the form
     * @param object $defaults
     */
    public function set_data($defaults) {
        global $COURSE;

        $context = context_course::instance($COURSE->id);

        $defaults->valueformat = FORMAT_HTML;

        $drafteditorid = file_get_submitted_draft_itemid('value_editor');
        $currenttext = file_prepare_draft_area(
            $drafteditorid,
            $context->id,
            'local_staticguitexts',
            $this->key,
            0,
            $this->editoroptions,
            $defaults->value
        );
        $defaults = file_prepare_standard_editor(
            $defaults,
            'value',
            $this->editoroptions,
            $context,
            'local_staticguitexts',
            $this->key,
            0
        );
        $defaults->value = ['text' => $currenttext, 'format' => FORMAT_HTML, 'itemid' => $drafteditorid];

        parent::set_data($defaults);
    }
}
