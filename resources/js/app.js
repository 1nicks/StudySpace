import 'bootstrap';
import $ from 'jquery';
import { initMaterialForm } from './material-form';
import { initPhotoField } from './photo';
import { initProgress } from './progress';
import { initSidebar } from './sidebar';

$(function () {
    initSidebar();
    initPhotoField();
    initProgress();

    // Pede confirmação antes de ações sensíveis, como inativar um registro.
    $(document).on('submit', 'form[data-confirm]', function (event) {
        if (!window.confirm($(this).data('confirm'))) {
            event.preventDefault();
        }
    });

    // Evita envio duplicado do mesmo formulário.
    $(document).on('submit', 'form', function (event) {
        if (!event.isDefaultPrevented()) {
            $(this).find('button[type="submit"]').prop('disabled', true);
        }
    });

    // Ao voltar pelo histórico, a página pode reaparecer com o botão desabilitado.
    $(window).on('pageshow', function () {
        $('form button[type="submit"]').prop('disabled', false);
    });

    // Curso só se aplica a estudantes. O servidor valida a mesma regra.
    const $role = $('[data-role-select]');
    const $course = $('[data-course-field]');

    function toggleCourseField() {
        const isStudent = $role.val() === 'student';

        $course.prop('hidden', !isStudent).find('select').prop('disabled', !isStudent);
    }

    if ($role.length && $course.length) {
        $role.on('change', toggleCourseField);
        toggleCourseField();
    }

    initMaterialForm();
});
