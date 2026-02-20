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
 * Curriculum enrolment plugin.
 *
 * This plugin is used to identify enrolments managed automatically by the
 * local_curriculum component. It does not allow manual enrolment or
 * unenrolment through the standard UI.
 *
 * @package    enrol_curriculum
 * @copyright  2026 David Herney @ BambuCo
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class enrol_curriculum_plugin extends enrol_plugin {
    /**
     * Users cannot manually enrol themselves or others via this plugin.
     *
     * @param stdClass $instance
     * @return bool
     */
    public function allow_enrol(stdClass $instance) {
        return false;
    }

    /**
     * Users cannot be manually unenrolled via this plugin.
     *
     * @param stdClass $instance
     * @return bool
     */
    public function allow_unenrol(stdClass $instance) {
        return false;
    }

    /**
     * Nobody may unenrol users through the standard UI.
     *
     * @param stdClass $instance
     * @param stdClass $ue
     * @return bool
     */
    public function allow_unenrol_user(stdClass $instance, stdClass $ue) {
        return false;
    }

    /**
     * Enrolment status cannot be changed manually.
     *
     * @param stdClass $instance
     * @return bool
     */
    public function allow_manage(stdClass $instance) {
        return false;
    }

    /**
     * Can current user add an instance of this enrolment type to the course.
     *
     * @param int $courseid
     * @return bool
     */
    public function can_add_instance($courseid) {
        $coursecontext = context_course::instance($courseid);
        if (
            !has_capability('moodle/course:enrolconfig', $coursecontext) ||
            !has_capability('enrol/curriculum:config', $coursecontext)
        ) {
            return false;
        }
        return true;
    }

    /**
     * Is it possible to hide/show enrol instance via standard UI?
     *
     * @param stdClass $instance
     * @return bool
     */
    public function can_hide_show_instance($instance) {
        $context = context_course::instance($instance->courseid);
        return has_capability('enrol/curriculum:config', $context);
    }

    /**
     * Is it possible to delete enrol instance via standard UI?
     *
     * @param stdClass $instance
     * @return bool
     */
    public function can_delete_instance($instance) {
        $context = context_course::instance($instance->courseid);
        return has_capability('enrol/curriculum:config', $context);
    }

    /**
     * Displays the enrolment type in the "Add method" selector.
     *
     * @return bool
     */
    public function use_standard_editing_ui() {
        return true;
    }

    /**
     * Returns localised name of enrol instance.
     *
     * @param stdClass $instance
     * @return string
     */
    public function get_instance_name($instance) {
        if (empty($instance)) {
            return get_string('pluginname', 'enrol_curriculum');
        }

        if (!empty($instance->name)) {
            return format_string($instance->name, true, ['context' => context_course::instance($instance->courseid)]);
        }

        return get_string('pluginname', 'enrol_curriculum');
    }

    /**
     * Returns information to display in the course enrolment method list.
     *
     * @param stdClass $instance
     * @return string
     */
    public function get_description_text($instance) {
        return get_string('pluginname_desc', 'enrol_curriculum');
    }

    /**
     * Perform custom validation of the data used to edit the instance.
     *
     * @param array $data array of ("fieldname"=>value) of submitted data
     * @param array $files array of uploaded files "element_name"=>tmp_file_path
     * @param object $instance The instance data loaded from the DB.
     * @param context $context The context of the instance we are editing
     * @return array of "element_name"=>"error_description" if there are errors,
     *         or an empty array if everything is OK.
     */
    public function edit_instance_validation($data, $files, $instance, $context) {
        return [];
    }

    /**
     * Returns an enrol_user_button if the current user can unenrol users.
     *
     * This plugin does not support manual enrolment, so this always returns false.
     *
     * @param course_enrolment_manager $manager
     * @return false
     */
    public function get_manual_enrol_button(course_enrolment_manager $manager) {
        return false;
    }

    /**
     * Gets an array of the user enrolment actions.
     *
     * No actions are available since this plugin is fully automated.
     *
     * @param course_enrolment_manager $manager
     * @param stdClass $ue
     * @return array
     */
    public function get_user_enrolment_actions(course_enrolment_manager $manager, $ue) {
        return [];
    }

    /**
     * Returns true if the plugin has one or more bulk operations.
     *
     * @param course_enrolment_manager $manager
     * @return bool
     */
    public function has_bulk_operations(course_enrolment_manager $manager) {
        return false;
    }
}
