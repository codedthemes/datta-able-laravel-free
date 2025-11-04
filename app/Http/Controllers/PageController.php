<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
$data = [
    'layouts'=> 'vertical',
    'sublayouts'=> '',
    'darktheme'=> 'false',
    'rtltheme'=> 'false',
    'bodyclass'=> '',
    'menuclass'=> 'menupos-fixed',
    'headerclass'=> ''
];
class PageController extends Controller
{
    public function __construct()
    {
        $this->data = [
            'layouts'=> 'vertical',
            'sublayouts'=> '',
            'darktheme'=> 'false',
            'rtltheme'=> 'false',
            'bodyclass'=> '',
            'menuclass'=> 'menupos-fixed',
            'headerclass'=> ''
        ];
    }
    public function auth_reset_password() { return view('html.auth-reset-password', $this->data); }
    public function auth_reset_password_v2() { return view('html.auth-reset-password-v2', $this->data); }
    public function auth_reset_password_v3() { return view('html.auth-reset-password-v3', $this->data); }
    public function auth_reset_password_v4() { return view('html.auth-reset-password-v4', $this->data); }
    public function auth_reset_password_v5() { return view('html.auth-reset-password-v5', $this->data); }
    public function auth_signin() { return view('html.auth-signin', $this->data); }
    public function auth_sign_in_social() { return view('html.auth-signin', $this->data); }
    public function auth_lock_screen() { return view('html.auth-signin', $this->data); }

    public function auth_signin_signup() { return view('html.auth-signin-signup', $this->data); }
    public function auth_signin_tab() { return view('html.auth-signin-tab', $this->data); }
    public function auth_signin_v2() { return view('html.auth-signin-v2', $this->data); }
    public function auth_signin_v3() { return view('html.auth-signin-v3', $this->data); }
    public function auth_signin_v4() { return view('html.auth-signin-v4', $this->data); }
    public function auth_signin_v5() { return view('html.auth-signin-v5', $this->data); }
    public function auth_signup() { return view('html.auth-signup', $this->data); }

    public function auth_signup_v2() { return view('html.auth-signup-v2', $this->data); }
    public function auth_signup_v3() { return view('html.auth-signup-v3', $this->data); }
    public function auth_signup_v4() { return view('html.auth-signup-v4', $this->data); }
    public function auth_signup_v5() { return view('html.auth-signup-v5', $this->data); }
    public function auth_subscribe() { return view('html.auth-subscribe', $this->data); }
    
    public function ac_alert() { return view('html.ac_alert', $this->data); }
    public function ac_datepicker_componant() { return view('html.ac-datepicker-componant', $this->data); }
    public function ac_gridstack() { return view('html.ac_gridstack', $this->data); }
    public function ac_lightbox() { return view('html.ac_lightbox', $this->data); }
    public function ac_modal() { return view('html.ac_modal', $this->data); }
    public function ac_nestable() { return view('html.ac_nestable', $this->data); }
    public function ac_notification() { return view('html.ac_notification', $this->data); }
    public function ac_pnotify() { return view('html.ac_pnotify', $this->data); }
    public function ac_rangeslider() { return view('html.ac_rangeslider', $this->data); }
    public function ac_rating() { return view('html.ac_rating', $this->data); }
    public function ac_slider() { return view('html.ac_slider', $this->data); }
    public function ac_syntax_highlighter() { return view('html.ac_syntax_highlighter', $this->data); }
    public function ac_toolbar() { return view('html.ac_toolbar', $this->data); }
    public function ac_tour() { return view('html.ac_tour', $this->data); }
    public function ac_treeview() { return view('html.ac_treeview', $this->data); }
    public function animation() { return view('html.animation', $this->data); }
    public function auth_change_password() { return view('html.auth-change-password', $this->data); }
    public function auth_map_form() { return view('html.auth-map-form', $this->data); }
    public function auth_Personal_Information() { return view('html.auth-Personal-Information', $this->data); }
    public function auth_profile_settings() { return view('html.auth-profile-settings', $this->data); }

    public function bc_alert() { return view('html.bc_alert', $this->data); }
    public function bc_badges() { return view('html.bc_badges', $this->data); }
    public function bc_breadcrumb_pagination() { return view('html.bc_breadcrumb-pagination', $this->data); }
    public function bc_button() { return view('html.bc_button', $this->data); }
    public function bc_card() { return view('html.bc_card', $this->data); }
    public function bc_carousel() { return view('html.bc_carousel', $this->data); }
    public function bc_collapse() { return view('html.bc_collapse', $this->data); }
    public function bc_extra() { return view('html.bc_extra', $this->data); }
    public function bc_grid() { return view('html.bc_grid', $this->data); }
    public function bc_modal() { return view('html.bc_modal', $this->data); }
    public function bc_progress() { return view('html.bc_progress', $this->data); }
    public function bc_spinner() { return view('html.bc_spinner', $this->data); }
    public function bc_tabs() { return view('html.bc_tabs', $this->data); }
    public function bc_toasts() { return view('html.bc_toasts', $this->data); }
    public function bc_tooltip_popover() { return view('html.bc_tooltip-popover', $this->data); }
    public function bc_typography() { return view('html.bc_typography', $this->data); }
    public function chart_am() { return view('html.chart-am', $this->data); }
    public function chart_chartjs() { return view('html.chart-chartjs', $this->data); }
    public function chart_echart() { return view('html.chart-echart', $this->data); }
    public function chart_google() { return view('html.chart-google', $this->data); }
    public function chart_highchart() { return view('html.chart-highchart', $this->data); }
    public function chart_knob() { return view('html.chart-knob', $this->data); }
    public function chart_morris() { return view('html.chart-morris', $this->data); }
    public function chart_nvd3() { return view('html.chart-nvd3', $this->data); }
    public function chart_peity() { return view('html.chart-peity', $this->data); }
    public function chart_radial() { return view('html.chart-radial', $this->data); }
    public function dashboard_analytics() { return view('html.dashboard-analytics', $this->data); }
    public function dashboard_crm() { return view('html.dashboard-crm', $this->data); }
    public function dashboard_crypto() { return view('html.dashboard-crypto', $this->data); }
    public function dashboard_ecommerce() { return view('html.dashboard-ecommerce', $this->data); }
    public function dashboard_project() { return view('html.dashboard-project', $this->data); }
    public function docs() { return view('html.docs', $this->data); }
    public function docs_gulp() { return view('html.docs-gulp', $this->data); }
    public function editor_balloon() { return view('html.editor-balloon', $this->data); }
    public function editor_classic() { return view('html.editor-classic', $this->data); }
    public function editor_document() { return view('html.editor-document', $this->data); }
    public function editor_inline() { return view('html.editor-inline', $this->data); }
    public function editor_tinymce() { return view('html.editor-tinymce', $this->data); }
    public function editor_trumbowyg() { return view('html.editor-trumbowyg', $this->data); }
    public function file_upload() { return view('html.file-upload', $this->data); }
    public function form2_basic() { return view('html.form2_basic', $this->data); }
    public function form2_checkbox() { return view('html.form2_checkbox', $this->data); }
    public function form2_choices() { return view('html.form2_choices', $this->data); }
    public function form2_clipboard() { return view('html.form2_clipboard', $this->data); }
    public function form2_datepicker() { return view('html.form2_datepicker', $this->data); }
    public function form2_daterangepicker() { return view('html.form2_daterangepicker', $this->data); }
    public function form2_flu_uppy() { return view('html.form2_flu-uppy', $this->data); }
    public function form2_input_group() { return view('html.form2_input_group', $this->data); }
    public function form2_inputmask() { return view('html.form2_inputmask', $this->data); }
    public function form2_lay_actionbars() { return view('html.form2_lay-actionbars', $this->data); }
    public function form2_lay_default() { return view('html.form2_lay-default', $this->data); }
    public function form2_lay_multicolumn() { return view('html.form2_lay-multicolumn', $this->data); }
    public function form2_lay_stickyactionbars() { return view('html.form2_lay-stickyactionbars', $this->data); }
    public function form2_markdown() { return view('html.form2_markdown', $this->data); }
    public function form2_mat_datetimepicker() { return view('html.form2_mat-datetimepicker', $this->data); }
    public function form2_maxlength() { return view('html.form2_maxlength', $this->data); }
    public function form2_megaoption() { return view('html.form2_megaoption', $this->data); }
    public function form2_nouislider() { return view('html.form2_nouislider', $this->data); }
    public function form2_quill() { return view('html.form2_quill', $this->data); }
    public function form2_radio() { return view('html.form2_radio', $this->data); }
    public function form2_rangeslider() { return view('html.form2_rangeslider', $this->data); }
    public function form2_recaptcha() { return view('html.form2_recaptcha', $this->data); }
    public function form2_repeater() { return view('html.form2_repeater', $this->data); }
    public function form2_summernote() { return view('html.form2_summernote', $this->data); }
    public function form2_switch() { return view('html.form2_switch', $this->data); }
    public function form2_switchjs() { return view('html.form2_switchjs', $this->data); }
    public function form2_tags_input() { return view('html.form2_tags-input', $this->data); }
    public function form2_timepicker() { return view('html.form2_timepicker', $this->data); }
    public function form2_tinymce() { return view('html.form2_tinymce', $this->data); }
    public function form2_touchspin() { return view('html.form2_touchspin', $this->data); }
    public function form2_typeahead() { return view('html.form2_typeahead', $this->data); }
    public function form_elements_advance() { return view('html.form-elements-advance', $this->data); }
    public function form_elements() { return view('html.form_elements', $this->data); }
    public function form_masking() { return view('html.form-masking', $this->data); }
    public function form_picker() { return view('html.form-picker', $this->data); }
    public function form_select() { return view('html.form-select', $this->data); }
    public function form_validation() { return view('html.form-validation', $this->data); }
    public function full_calendar() { return view('html.full-calendar', $this->data); }
    public function gallery_advance() { return view('html.gallery-advance', $this->data); }
    public function gallery_grid() { return view('html.gallery-grid', $this->data); }
    public function gallery_masonry() { return view('html.gallery-masonry', $this->data); }
    public function icon_feather() { return view('html.icon-feather', $this->data); }
    public function icon_flag() { return view('html.icon-flag', $this->data); }
    public function icon_fontawsome() { return view('html.icon-fontawsome', $this->data); }
    public function icon_material() { return view('html.icon-material', $this->data); }
    public function icon_simple_line() { return view('html.icon-simple-line', $this->data); }
    public function icon_themify() { return view('html.icon-themify', $this->data); }
    public function image_crop() { return view('html.image_crop', $this->data); }
    public function index_1() { return view('html.index-1', $this->data); }
    public function index_2_2() { return view('html.index-2-2', $this->data); }
    public function index_2() { return view('html.index-2', $this->data); }
    public function index_3() { return view('html.index-3', $this->data); }
    public function index_4_2() { return view('html.index-4-2', $this->data); }
    public function index_4() { return view('html.index-4', $this->data); }
    public function index_5_h() { return view('html.index-5-h', $this->data); }
    public function index_6() { return view('html.index-6', $this->data); }
    public function index_8() { return view('html.index-8', $this->data); }
    public function dashboard() { return view('html.index', $this->data); }
    public function index() { return view('html.index', $this->data); }
    public function index_light() { return view('html.index-light', $this->data); }
    public function invoice() { return view('html.invoice', $this->data); }
    public function invoice_list() { return view('html.invoice-list', $this->data); }
    public function invoice_summary() { return view('html.invoice-summary', $this->data); }
    public function layout_box() { return view('html.layout-box', $this->data); }
    public function layout_dark() { return view('html.layout-dark', $this->data); }
    public function layout_fixed() { return view('html.layout-fixed', $this->data); }
    public function layout_horizontal() { return view('html.layout-horizontal', $this->data); }
    public function layout_light() { return view('html.layout-light', $this->data); }
    public function layout_menu_fixed() { return view('html.layout-menu-fixed', $this->data); }
    public function layout_menu_icon() { return view('html.layout-menu-icon', $this->data); }
    public function layout_mini_menu() { return view('html.layout-mini-menu', $this->data); }
    public function layout_rtl() { return view('html.layout-rtl', $this->data); }
    public function layout_static() { return view('html.layout-static', $this->data); }
    public function maint_comming_soon() { return view('html.maint-comming-soon', $this->data); }
    public function maint_error() { return view('html.maint-error', $this->data); }
    public function maint_offline_ui() { return view('html.maint-offline-ui', $this->data); }
    public function map_api() { return view('html.map-api', $this->data); }
    public function map_google() { return view('html.map-google', $this->data); }
    public function map_vector() { return view('html.map-vector', $this->data); }
    public function message() { return view('html.message', $this->data); }
    public function email_inbox() { return view('html.message', $this->data); }
    public function sample_page() { return view('html.sample-page', $this->data); }
    public function task_board() { return view('html.task-board', $this->data); }
    public function task_detail() { return view('html.task-detail', $this->data); }
    public function task_list() { return view('html.task-list', $this->data); }
    public function tbl_bootstrap() { return view('html.tbl_bootstrap', $this->data); }
    public function tbl_datatable() { return view('html.tbl_datatable', $this->data); }
    public function tbl_foo() { return view('html.tbl_foo', $this->data); }
    public function todo() { return view('html.todo', $this->data); }
    public function user_card() { return view('html.user-card', $this->data); }
    public function user_list() { return view('html.user-list', $this->data); }
    public function user_profile() { return view('html.user-profile', $this->data); }
    public function user_profile_social() { return view('html.user-profile-social', $this->data); }
    public function widget_chart() { return view('html.widget-chart', $this->data); }
    public function widget_data() { return view('html.widget-data', $this->data); }
    public function widget_statistic() { return view('html.widget-statistic', $this->data); }
    public function widget_table() { return view('html.widget-table', $this->data); }
    public function widget_user_card() { return view('html.widget-user-card', $this->data); }

    public function extrapages_landingpage_index() { return view('html.extrapages.landingpage.index', $this->data); }
    public function extrapages_404_2_index() { return view('html.extrapages.404.2.index', $this->data); }
}
