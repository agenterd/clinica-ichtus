<?php

declare(strict_types=1);

/** @return list<array{id: string, title: string}> */
function ichtus_dental_specialty_topics(): array
{
    return [
        ['id' => 'esp-odonto-general', 'title' => 'Odontología General'],
        ['id' => 'esp-ortodoncia', 'title' => 'Ortodoncia'],
        ['id' => 'esp-endodoncia', 'title' => 'Endodoncia'],
        ['id' => 'esp-implantes', 'title' => 'Implantes'],
        ['id' => 'esp-periodoncia', 'title' => 'Periodoncia'],
        ['id' => 'esp-estetica-facial', 'title' => 'Estética Facial'],
        ['id' => 'esp-ortodoncia-interceptiva', 'title' => 'Ortodoncia Interceptiva'],
        ['id' => 'esp-rayos', 'title' => 'Rayos'],
    ];
}

/** @return list<array{id: string, title: string}> */
function ichtus_medicina_specialty_topics(): array
{
    return [
        ['id' => 'esp-medicina-general', 'title' => 'Medicina General'],
        ['id' => 'esp-cirugia-gastrica', 'title' => 'Cirugía Gástrica'],
        ['id' => 'esp-kinesiologia', 'title' => 'Kinesiología'],
        ['id' => 'esp-fonoaudiologia', 'title' => 'Fonoaudiología'],
        ['id' => 'esp-psicologia', 'title' => 'Psicología'],
        ['id' => 'esp-neurologia', 'title' => 'Neurología'],
        ['id' => 'esp-traumatologia', 'title' => 'Traumatología'],
        ['id' => 'esp-examenes', 'title' => 'Toma de Exámenes'],
        ['id' => 'esp-ecografias', 'title' => 'Ecografías'],
    ];
}
