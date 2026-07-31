"""Datos de especialidades para tarjetas Área Dental / Área Médica."""

DENTAL_CARDS = [
    {
        "id": "esp-odonto-general",
        "title": "Odontología General",
        "excerpt": "Diagnóstico, prevención y tratamiento de enfermedades bucales comunes como caries, gingivitis y limpiezas dentales.",
        "detail": (
            "<p>Diagnóstico, prevención y tratamiento de enfermedades bucales comunes (caries, gingivitis, limpiezas dentales, etc.).</p>"
            "<ul class=\"specialty-list\"><li>Urgencias</li><li>Endodoncia</li><li>Limpiezas</li>"
            "<li>Blanqueamiento</li><li>Prótesis fija y removible</li></ul>"
        ),
    },
    {
        "id": "esp-ortodoncia",
        "title": "Ortodoncia",
        "excerpt": "Corrección de malposiciones dentarias y anomalías en la mordida con brackets, alineadores y aparatos fijos o removibles.",
        "detail": (
            "<p><strong>Correctiva e interceptiva.</strong> Corrección de malposiciones dentarias y anomalías en la mordida "
            "mediante el uso de brackets, alineadores, aparatos fijos y removibles.</p>"
        ),
    },
    {
        "id": "esp-endodoncia",
        "title": "Endodoncia",
        "excerpt": "Tratamiento de conductos para eliminar pulpa dañada o infectada y conservar el diente.",
        "detail": (
            "<p>La endodoncia, también conocida como tratamiento de conductos, trata las enfermedades que afectan la pulpa dentaria, "
            "el tejido blando dentro del diente. Se realiza para eliminar la pulpa dañada o infectada y luego sellar el diente.</p>"
        ),
    },
    {
        "id": "esp-implantes",
        "title": "Implantes",
        "excerpt": "Reemplazo de dientes perdidos mediante implantes dentales que devuelven estética y función masticatoria.",
        "detail": (
            "<p>La implantología se enfoca en la colocación de implantes dentales para reemplazar dientes perdidos. "
            "Este proceso implica la colocación quirúrgica de un implante, para luego sujetar una prótesis dental, "
            "devolviendo estética y función masticatoria.</p>"
        ),
    },
    {
        "id": "esp-periodoncia",
        "title": "Periodoncia",
        "excerpt": "Cuidado de encías, hueso y ligamento periodontal; prevención y tratamiento de gingivitis y periodontitis.",
        "detail": (
            "<p>Se enfoca en el cuidado de los tejidos que rodean y soportan los dientes, incluyendo las encías, el hueso "
            "y el ligamento periodontal. Su objetivo principal es prevenir, diagnosticar y tratar enfermedades como la "
            "gingivitis y la periodontitis.</p>"
        ),
    },
    {
        "id": "esp-estetica-facial",
        "title": "Estética Facial",
        "excerpt": "Tratamientos no quirúrgicos para mejorar la apariencia del rostro, corregir signos de envejecimiento y embellecer la piel.",
        "detail": (
            "<p>Tratamientos no quirúrgicos que tienen como objetivo mejorar la apariencia del rostro, corregir los signos "
            "de envejecimiento y embellecer la piel.</p>"
            "<ul class=\"specialty-list\"><li>Perfilado de labios</li><li>Rinomodelación</li>"
            "<li>Botox frente y entrecejo</li><li>Botox full face</li><li>Mesoterapia</li>"
            "<li>Bioestimulación de colágeno</li><li>Hilos PDO bioestimuladores</li>"
            "<li>Hilos tensores</li><li>Mesolipopapada</li></ul>"
        ),
    },
    {
        "id": "esp-ortodoncia-interceptiva",
        "title": "Ortodoncia Interceptiva",
        "excerpt": "Tratamiento temprano en niños para corregir problemas de crecimiento dental y maxilar antes de que se agraven.",
        "detail": (
            "<p>La ortodoncia interceptiva busca detectar y corregir a tiempo alteraciones en el desarrollo dentario y maxilar "
            "en pacientes en crecimiento. Mediante aparatos removibles o fijos se guía el desarrollo óseo y dental, "
            "facilitando tratamientos futuros más simples y efectivos.</p>"
        ),
    },
    {
        "id": "esp-rayos",
        "title": "Rayos (Periapicales y Panorámicas)",
        "excerpt": "Radiografías dentales para diagnóstico preciso, planificación de tratamientos y control clínico.",
        "detail": (
            "<p>Estudios radiográficos periapicales y panorámicos que permiten visualizar dientes, raíces, hueso alveolar "
            "y estructuras maxilofaciales. Son fundamentales para el diagnóstico de caries, lesiones, dientes retenidos, "
            "planificación de implantes, ortodoncia y evaluación integral de la salud bucal.</p>"
        ),
    },
]

MEDICINA_CARDS = [
    {
        "id": "esp-medicina-general",
        "title": "Medicina General",
        "excerpt": "Atención primaria para adultos y niños: enfermedades comunes, chequeos preventivos y seguimiento de crónicos.",
        "detail": (
            "<p><strong>Atención primaria:</strong> evaluación y tratamiento para adultos y niños, abordando enfermedades "
            "comunes, infecciones, dolores musculares, trastornos digestivos, chequeos preventivos y seguimiento de "
            "condiciones crónicas.</p>"
            "<ul class=\"specialty-list\"><li>Medicina general adulto y niño</li><li>Control niño sano</li>"
            "<li>Control paciente crónico (diabetes, hipertensión, cardiovascular, artrosis, hipotiroidismo)</li>"
            "<li>Suturas y curaciones de heridas</li><li>Salud mental adulto e infantil</li><li>Lavados de oídos</li></ul>"
        ),
    },
    {
        "id": "esp-cirugia-gastrica",
        "title": "Cirugía Gástrica",
        "excerpt": "Diagnóstico y tratamiento de trastornos digestivos, enfermedades hepáticas y cirugía bariátrica.",
        "detail": (
            "<p>Evaluación y diagnóstico de trastornos digestivos, enfermedades hepáticas y pancreáticas, con coordinación "
            "de exámenes especializados cuando sea necesario.</p>"
            "<ul class=\"specialty-list\"><li>Cirugía coloproctológica</li><li>Cirugía bariátrica</li>"
            "<li>Cirugía de pared abdominal</li><li>Cirugía de cabeza y cuello</li>"
            "<li>Cirugías generales y reconstructivas</li><li>Consulta de gastroenterología</li></ul>"
        ),
    },
    {
        "id": "esp-kinesiologia",
        "title": "Kinesiología",
        "excerpt": "Rehabilitación física y funcional para lesiones musculoesqueléticas, dolor crónico y recuperación postoperatoria.",
        "detail": (
            "<p>Rehabilitación física y funcional para pacientes con lesiones musculoesqueléticas o neurológicas.</p>"
            "<ul class=\"specialty-list\"><li>Rehabilitación musculoesquelética</li><li>Terapias postoperatorias</li>"
            "<li>Manejo del dolor crónico</li><li>Mejoramiento de la movilidad y funcionalidad</li>"
            "<li>Kinesiología traumatológica adulto y niño</li><li>Kinesiología respiratoria pediátrica</li>"
            "<li>Masaje de relajación</li><li>Drenajes linfáticos</li></ul>"
        ),
    },
    {
        "id": "esp-fonoaudiologia",
        "title": "Fonoaudiología",
        "excerpt": "Evaluación y tratamiento del habla, lenguaje, audición, voz y deglución.",
        "detail": (
            "<p>Disciplina de la salud que se enfoca en la comunicación humana, incluyendo aspectos como el habla, "
            "lenguaje, audición, voz y deglución.</p>"
        ),
    },
    {
        "id": "esp-psicologia",
        "title": "Psicología",
        "excerpt": "Apoyo en salud mental: ansiedad, depresión, estrés y acompañamiento emocional para adultos, niños y familias.",
        "detail": (
            "<p>Apoyo en salud mental para tratar trastornos emocionales, ansiedad, depresión y otros desafíos psicológicos.</p>"
            "<ul class=\"specialty-list\"><li>Psicoterapia individual</li><li>Terapia de pareja y familiar</li>"
            "<li>Evaluaciones psicológicas</li><li>Psicología infantil y adulto</li>"
            "<li>Orientación psicológica y técnicas de relajación</li></ul>"
        ),
    },
    {
        "id": "esp-neurologia",
        "title": "Neurología",
        "excerpt": "Diagnóstico y tratamiento de enfermedades del sistema nervioso central y periférico.",
        "detail": (
            "<p>Se dedica al estudio, diagnóstico, tratamiento y prevención de enfermedades que afectan al sistema nervioso.</p>"
            "<ul class=\"specialty-list\"><li>Migrañas y otras cefaleas</li><li>ACV</li>"
            "<li>Insomnio y trastornos del sueño</li><li>Alzheimer y otras demencias</li>"
            "<li>Temblor y enfermedad de Parkinson</li><li>Epilepsia</li></ul>"
        ),
    },
    {
        "id": "esp-traumatologia",
        "title": "Traumatología",
        "excerpt": "Diagnóstico y tratamiento de lesiones y enfermedades del sistema musculoesquelético.",
        "detail": (
            "<p>Diagnóstico y tratamiento de lesiones y enfermedades del sistema musculoesquelético.</p>"
            "<ul class=\"specialty-list\"><li>Patología inflamatoria osteoarticular</li><li>Patología degenerativa (artrosis)</li>"
            "<li>Lesiones traumáticas de miembros</li><li>Patología de columna</li>"
            "<li>Patología reumática</li><li>Infiltraciones intraarticulares y peritendinosas</li></ul>"
        ),
    },
    {
        "id": "esp-examenes",
        "title": "Toma de Exámenes",
        "excerpt": "Recolección de muestras biológicas para análisis de laboratorio con información clínica confiable.",
        "detail": (
            "<p>Los exámenes de laboratorio consisten en la recolección de una muestra biológica (sangre, orina, etc.) "
            "para realizar un análisis y obtener información relevante para la salud del paciente.</p>"
        ),
    },
    {
        "id": "esp-ecografias",
        "title": "Ecografías",
        "excerpt": "Estudios por imagen con ultrasonido para evaluar órganos y tejidos internos.",
        "detail": (
            "<p>Prueba de diagnóstico por imagen que utiliza ondas sonoras de alta frecuencia para crear imágenes de los "
            "órganos, tejidos y estructuras internas del cuerpo.</p>"
            "<ul class=\"specialty-list\"><li>Abdominal</li><li>Ginecológicas y transvaginal</li>"
            "<li>Seguimiento de ovulación</li><li>Pélvica masculina</li><li>Renal</li>"
            "<li>Mamaria bilateral</li><li>Testicular</li><li>Tiroidea</li>"
            "<li>Partes blandas o musculoesquelética</li></ul>"
        ),
    },
    {
        "id": "esp-gine-obstetricia",
        "title": "Ginecología y Obstetricia",
        "excerpt": "Salud femenina integral: controles ginecológicos, embarazo, planificación familiar y puericultura.",
        "detail": (
            "<p>Atención integral a la salud femenina, desde controles ginecológicos hasta seguimiento del embarazo y "
            "planificación familiar.</p>"
            "<ul class=\"specialty-list\"><li>Controles prenatales y ginecológicos preventivos</li>"
            "<li>Ecografía obstétrica y ginecológica</li><li>Planificación familiar y anticoncepción</li>"
            "<li>Climaterio y menopausia</li><li>PAP, colposcopía y estudio de infertilidad</li></ul>"
        ),
    },
    {
        "id": "esp-nutricion",
        "title": "Nutrición",
        "excerpt": "Evaluación nutricional personalizada y orientación dietética para una alimentación saludable.",
        "detail": (
            "<ul class=\"specialty-list\"><li>Evaluación nutricional personalizada</li>"
            "<li>Asesoramiento dietético y planificación de dietas equilibradas</li>"
            "<li>Manejo de sobrepeso, obesidad, diabetes e hipertensión</li>"
            "<li>Educación nutricional</li></ul>"
        ),
    },
]
