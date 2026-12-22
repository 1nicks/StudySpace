<?php

namespace App\Support;

/**
 * Grades de exemplo das páginas públicas. São ilustrativas: não vêm do banco
 * nem viram cadastro.
 */
class ExampleGrades
{
    /**
     * Cursos no formato [nome => [período => disciplinas]].
     *
     * @return array<string, array<int, list<array{name: string, code: string, workload_hours: int}>>>
     */
    public static function all(): array
    {
        return array_map(
            fn (array $terms) => array_map(
                fn (array $subjects) => array_map(
                    fn (array $subject) => array_combine(['name', 'code', 'workload_hours'], $subject),
                    $subjects,
                ),
                $terms,
            ),
            self::COURSES,
        );
    }

    private const COURSES = [
        'Sistemas de Informação' => [
            1 => [['Algoritmos', 'ALG1', 80], ['Matemática Discreta', 'MAT1', 60], ['Teoria Geral de Sistemas', 'TGS', 40]],
            2 => [['Estrutura de Dados I', 'ED1', 80], ['Cálculo I', 'CAL1', 60], ['Organização de Computadores', 'ORG', 60]],
            3 => [['Estrutura de Dados II', 'ED2', 80], ['Banco de Dados I', 'BD1', 80], ['Estatística', 'EST', 40]],
            4 => [['Programação Orientada a Objetos', 'POO', 80], ['Sistemas Operacionais', 'SO', 60], ['Banco de Dados II', 'BD2', 60]],
            5 => [['Engenharia de Software', 'ENG1', 80], ['Redes de Computadores', 'RED', 80], ['Pesquisa Operacional', 'PO', 60]],
            6 => [['Desenvolvimento Web', 'WEB', 120], ['Gestão de Projetos', 'GPR', 40], ['Interação Humano-Computador', 'IHC', 40]],
        ],
        'Enfermagem' => [
            1 => [['Anatomia Humana', 'ANA', 120], ['Citologia e Histologia', 'CIT', 60], ['História da Enfermagem', 'HIS', 30]],
            2 => [['Fisiologia', 'FIS', 80], ['Bioquímica', 'BIO', 60], ['Microbiologia', 'MIC', 60]],
            3 => [['Farmacologia', 'FAR', 80], ['Semiologia', 'SEM', 100], ['Ética Profissional', 'ETI', 30]],
            4 => [['Saúde do Adulto', 'ADU', 120], ['Epidemiologia', 'EPI', 60], ['Nutrição', 'NUT', 40]],
            5 => [['Saúde da Mulher', 'MUL', 100], ['Saúde da Criança', 'CRI', 100], ['Saúde Mental', 'MEN', 60]],
            6 => [['Centro Cirúrgico', 'CIR', 100], ['Saúde Coletiva', 'COL', 80], ['Gestão em Enfermagem', 'GES', 60]],
        ],
        'Direito' => [
            1 => [['Introdução ao Direito', 'IED', 80], ['Ciência Política', 'CPO', 60], ['Sociologia Jurídica', 'SOC', 40]],
            2 => [['Direito Civil I', 'CIV1', 80], ['Direito Constitucional I', 'CON1', 80], ['Filosofia do Direito', 'FIL', 40]],
            3 => [['Direito Penal I', 'PEN1', 80], ['Direito Civil II', 'CIV2', 80], ['Direito Constitucional II', 'CON2', 60]],
            4 => [['Direito Penal II', 'PEN2', 80], ['Direito Administrativo', 'ADM', 80], ['Processo Civil I', 'PRC1', 60]],
            5 => [['Direito do Trabalho', 'TRA', 80], ['Processo Civil II', 'PRC2', 80], ['Processo Penal', 'PRP', 60]],
            6 => [['Direito Tributário', 'TRI', 80], ['Direito Empresarial', 'EMP', 60], ['Prática Jurídica I', 'PRA1', 100]],
        ],
    ];
}
