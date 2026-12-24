<?php

namespace Database\Seeders;

use App\Models\Content;
use Illuminate\Database\Seeder;

/**
 * Campos editables del sitio de Juricorp Villanueva.
 *
 * Es seguro volver a ejecutarlo: actualiza la estructura (sección, etiqueta, tipo, ayuda, orden)
 * pero NUNCA pisa un valor que ya tenga contenido (lo editado desde el panel se respeta).
 *
 * Los textos largos vienen de la web anterior (database/seeders/data/juricorp.json).
 * Los archivos que empiezan con "/" viven en public/img y son los valores por defecto.
 */
class ContentSeeder extends Seeder
{
    public function run(): void
    {
        $data = json_decode(file_get_contents(database_path('seeders/data/juricorp.json')), true, 512, JSON_THROW_ON_ERROR);
        $a = $data['ajustes'];
        [$esencial, $cabal] = $data['prepago']['planes'];
        $medicos = $data['medicos'];
        $planMedicos = $medicos['planes'][0];
        $equipo = implode("\n", array_map(fn ($m) => $m['nombre'].' | '.$m['cargo'], $data['equipo']));
        $direccion = str_replace("\n", ' ', $a['sitio_direccion']);
        $condiciones = "En ambos planes los trabajos y servicios ofrecidos son para dentro del territorio paraguayo.\nLos traslados, pagos de impuestos, tasas, costos y contribuciones están a cargo del cliente.\nEl beneficiario abarca al cliente, su cónyuge y descendientes hasta el 1er. grado hasta su mayoría de edad.\nContrato mínimo de 12 meses.";
        $md = 'Formato: **negrita**, ### subtítulo, - lista. Deja una línea en blanco entre párrafos.';

        $fields = [
            // ── General ──────────────────────────────────────────────
            ['general', 'general.nombre_sitio', 'Nombre del sitio', 'text', 'Juricorp Villanueva', null],
            ['general', 'general.nombre_largo', 'Nombre completo', 'text', 'Villanueva Corporación Jurídica', null],
            ['general', 'general.logo', 'Logo (emblema)', 'image', '/img/marca/logo-emblema.png', 'PNG con fondo transparente.'],
            ['general', 'general.logo_texto', 'Logo (texto)', 'image', '/img/marca/logo-texto.png', 'Va al lado del emblema. Si lo quitas, se escribe el nombre del sitio.'],
            ['general', 'general.favicon', 'Ícono de la pestaña', 'image', '/img/marca/favicon.png', 'Imagen cuadrada.'],
            ['general', 'general.descripcion', 'Descripción corta (Google y pie de página)', 'textarea', $a['sitio_meta_descripcion'], null],
            ['general', 'general.whatsapp', 'Número de WhatsApp', 'text', '595972933566', 'Con código de país, sin + ni espacios. Ej: 595985123456. Vacío: no se muestra el botón de WhatsApp.'],
            ['general', 'general.whatsapp_mensaje', 'Texto de la burbuja de WhatsApp', 'text', '¿En qué podemos ayudarle?', null],
            ['general', 'general.facebook', 'Facebook', 'url', 'https://www.facebook.com/juricorpvillanueva', null],
            ['general', 'general.instagram', 'Instagram', 'url', null, 'Vacío: no se muestra.'],
            ['general', 'general.linkedin', 'LinkedIn', 'url', null, 'Vacío: no se muestra.'],
            ['general', 'general.youtube', 'YouTube', 'url', null, 'Vacío: no se muestra.'],
            ['general', 'general.copyright', 'Texto de derechos', 'text', 'Todos los derechos reservados · Juricorp Villanueva', null],

            // ══════════ PÁGINA: INICIO ══════════
            ['portada', 'portada.imagen', 'Imagen', 'image', '/img/portada/edificio-mariscal.jpg', 'Vertical u horizontal; se recorta sola.'],
            ['portada', 'portada.etiqueta', 'Etiqueta superior', 'text', $a['sitio_hero_etiqueta'], null],
            ['portada', 'portada.titulo', 'Título', 'text', $a['sitio_hero_titulo'], null],
            ['portada', 'portada.subtitulo', 'Subtítulo', 'textarea', $a['sitio_hero_texto'], null],
            ['portada', 'portada.boton_texto', 'Botón principal: texto', 'text', 'Solicite una cita', null],
            ['portada', 'portada.boton_enlace', 'Botón principal: enlace', 'url', '#contacto', null],
            ['portada', 'portada.boton2_texto', 'Botón secundario: texto', 'text', 'Nuestras áreas', 'Déjalo vacío para no mostrarlo.'],
            ['portada', 'portada.boton2_enlace', 'Botón secundario: enlace', 'url', '#areas', null],
            ['portada', 'portada.anios', 'Años de experiencia', 'text', $a['sitio_anios'], null],
            ['portada', 'portada.anios_texto', 'Texto de los años', 'text', $a['sitio_anios_texto'], null],

            ['inicio', 'inicio.areas_etiqueta', 'Áreas: etiqueta', 'text', 'Especialidades', null],
            ['inicio', 'inicio.areas_titulo', 'Áreas: título', 'text', 'Áreas de práctica', null],
            ['inicio', 'inicio.areas_texto', 'Áreas: texto', 'textarea', $a['sitio_areas_intro'], 'Las áreas se crean y editan en «Áreas de práctica».'],
            ['inicio', 'inicio.planes_etiqueta', 'Planes: etiqueta', 'text', 'Protección jurídica prepaga', null],
            ['inicio', 'inicio.planes_titulo', 'Planes: título', 'text', 'Planes para usted, su familia y su profesión', null],
            ['inicio', 'inicio.planes_texto', 'Planes: texto', 'textarea', 'Asesoramiento y defensa legal permanente con una cuota mensual fija.', null],
            ['inicio', 'inicio.nosotros_etiqueta', 'Nosotros: etiqueta', 'text', 'Nosotros', null],
            ['inicio', 'inicio.blog_etiqueta', 'Blog: etiqueta', 'text', 'Novedades', null],
            ['inicio', 'inicio.blog_titulo', 'Blog: título', 'text', 'Casos y noticias', null],

            // ══════════ PÁGINA: NOSOTROS (/nosotros) ══════════
            ['nosotros', 'nosotros.portada_imagen', 'Imagen de portada', 'image', '/img/portada/edificio-mariscal.jpg', 'Imagen ancha y horizontal.'],
            ['nosotros', 'nosotros.portada_etiqueta', 'Etiqueta', 'text', 'Quiénes somos', null],
            ['nosotros', 'nosotros.portada_titulo', 'Título', 'text', 'Nosotros', null],
            ['nosotros', 'nosotros.portada_subtitulo', 'Subtítulo', 'textarea', 'Un equipo de abogados que trabaja con profesionalidad para cubrir sus necesidades en el ámbito legal.', null],
            ['nosotros', 'nosotros.titulo', 'Título del texto', 'text', $a['sitio_nosotros_titulo'], null],
            ['nosotros', 'nosotros.texto', 'Texto', 'textarea', $a['sitio_nosotros_texto'], $md],
            ['nosotros', 'nosotros.imagen', 'Foto', 'image', '/img/nosotros/cesar-villanueva.jpg', 'Vertical.'],
            ['nosotros', 'nosotros.mision', 'Misión', 'textarea', $a['sitio_mision'], null],
            ['nosotros', 'nosotros.vision', 'Visión', 'textarea', $a['sitio_vision'], null],
            ['nosotros', 'nosotros.valores', 'Valores', 'textarea', $a['sitio_valores'], 'Uno por línea.'],
            ['nosotros', 'nosotros.equipo_titulo', 'Equipo: título', 'text', 'Nuestro equipo profesional', null],
            ['nosotros', 'nosotros.equipo_texto', 'Equipo: texto', 'textarea', $a['sitio_equipo_intro'], null],
            ['nosotros', 'nosotros.equipo', 'Equipo: integrantes', 'textarea', $equipo, 'Uno por línea: Nombre | Cargo'],
            ['nosotros', 'nosotros.cta_titulo', 'Llamado final: título', 'text', '¿Necesita asesoramiento legal?', 'Déjalo vacío para no mostrarlo.'],
            ['nosotros', 'nosotros.cta_texto', 'Llamado final: texto', 'text', 'Cuéntenos su caso y le orientaremos.', null],
            ['nosotros', 'nosotros.cta_boton', 'Llamado final: botón', 'text', 'Escríbanos', null],
            ['nosotros', 'nosotros.cta_enlace', 'Llamado final: enlace', 'url', '#contacto', null],

            // ══════════ PÁGINA: SERVICIO JURÍDICO PREPAGO (/servicios-juridicos) ══════════
            ['prepago', 'prepago.portada_imagen', 'Imagen de portada', 'image', '/img/portada/edificio-mariscal.jpg', 'Imagen ancha y horizontal.'],
            ['prepago', 'prepago.portada_etiqueta', 'Etiqueta', 'text', 'Servicio jurídico prepago', null],
            ['prepago', 'prepago.portada_titulo', 'Título', 'text', 'Protección jurídica prepaga', null],
            ['prepago', 'prepago.portada_subtitulo', 'Subtítulo', 'textarea', $data['prepago']['resumen'], null],
            ['prepago', 'prepago.intro', 'Presentación', 'textarea', 'Con nuestro **servicio jurídico de protección prepaga** usted y su familia cuentan con asesoramiento y defensa legal permanente, a cargo del equipo dirigido por el Abg. César Villanueva.', $md],
            ['prepago', 'prepago.plan1_nombre', 'Plan 1: nombre', 'text', $esencial['nombre'], null],
            ['prepago', 'prepago.plan1_precio', 'Plan 1: precio (Gs.)', 'text', $esencial['precio'], null],
            ['prepago', 'prepago.plan1_periodo', 'Plan 1: período', 'text', $esencial['periodo'], null],
            ['prepago', 'prepago.plan1_beneficios', 'Plan 1: beneficios principales', 'textarea', $esencial['resumen'], 'Uno por línea.'],
            ['prepago', 'prepago.plan1_detalle', 'Plan 1: cobertura completa', 'textarea', $esencial['detalle'], $md],
            ['prepago', 'prepago.plan2_nombre', 'Plan 2: nombre', 'text', $cabal['nombre'], null],
            ['prepago', 'prepago.plan2_precio', 'Plan 2: precio (Gs.)', 'text', $cabal['precio'], null],
            ['prepago', 'prepago.plan2_periodo', 'Plan 2: período', 'text', $cabal['periodo'], null],
            ['prepago', 'prepago.plan2_etiqueta', 'Plan 2: cinta', 'text', 'Recomendado', 'Déjalo vacío para no destacarlo.'],
            ['prepago', 'prepago.plan2_beneficios', 'Plan 2: beneficios principales', 'textarea', $cabal['resumen'], 'Uno por línea.'],
            ['prepago', 'prepago.plan2_detalle', 'Plan 2: cobertura completa', 'textarea', $cabal['detalle'], $md],
            ['prepago', 'prepago.condiciones', 'Condiciones', 'textarea', $condiciones, 'Una por línea.'],

            // ══════════ PÁGINA: MÉDICOS Y ODONTÓLOGOS (/medicos-y-odontologos) ══════════
            ['medicos', 'medicos.portada_imagen', 'Imagen de portada', 'image', '/img/portada/edificio-mariscal.jpg', 'Imagen ancha y horizontal.'],
            ['medicos', 'medicos.portada_etiqueta', 'Etiqueta', 'text', 'Médicos y odontólogos', null],
            ['medicos', 'medicos.portada_titulo', 'Título', 'text', 'Protegido jurídicamente en el ámbito profesional', null],
            ['medicos', 'medicos.portada_subtitulo', 'Subtítulo', 'textarea', $medicos['resumen'], null],
            ['medicos', 'medicos.banner', 'Imagen del texto', 'image', '/img/servicios/medicos-banner.png', 'Se muestra arriba del texto. Opcional.'],
            ['medicos', 'medicos.texto', 'Texto', 'textarea', $medicos['contenido'], $md],
            ['medicos', 'medicos.plan_nombre', 'Plan: nombre', 'text', $planMedicos['nombre'], null],
            ['medicos', 'medicos.plan_precio', 'Plan: precio (Gs.)', 'text', $planMedicos['precio'], null],
            ['medicos', 'medicos.plan_periodo', 'Plan: período', 'text', $planMedicos['periodo'], null],
            ['medicos', 'medicos.plan_beneficios', 'Plan: beneficios', 'textarea', $planMedicos['resumen'], 'Uno por línea.'],

            // ══════════ PÁGINA: BLOG (/blog) ══════════
            ['blog', 'blog.portada_imagen', 'Imagen de portada', 'image', '/img/portada/edificio-mariscal.jpg', 'Imagen ancha y horizontal.'],
            ['blog', 'blog.portada_etiqueta', 'Etiqueta', 'text', 'Novedades', null],
            ['blog', 'blog.portada_titulo', 'Título', 'text', 'Blog', null],
            ['blog', 'blog.portada_subtitulo', 'Subtítulo', 'textarea', 'Casos, noticias y videos del estudio.', null],
            ['blog', 'blog.vacio_texto', 'Texto cuando no hay entradas', 'text', 'Muy pronto compartiremos novedades. ¡Vuelva a visitarnos!', null],

            // ══════════ PÁGINA: ARTÍCULOS (/articulos) ══════════
            // Los artículos se cargan en el sistema JuriCorp; aquí solo los textos de la página.
            ['articulos', 'articulos.portada_imagen', 'Imagen de portada', 'image', '/img/portada/edificio-mariscal.jpg', 'Imagen ancha y horizontal.'],
            ['articulos', 'articulos.portada_etiqueta', 'Etiqueta', 'text', 'Publicaciones', null],
            ['articulos', 'articulos.portada_titulo', 'Título', 'text', 'Artículos jurídicos', null],
            ['articulos', 'articulos.portada_subtitulo', 'Subtítulo', 'textarea', 'Análisis y estudios elaborados por los profesionales del estudio, con su documento completo para descargar.', null],
            ['articulos', 'articulos.vacio_texto', 'Texto cuando no hay artículos', 'text', 'Muy pronto publicaremos nuevos artículos. ¡Vuelva a visitarnos!', null],

            // ══════════ PÁGINA: RESIDENCIA LEGAL Y FISCAL (/residencia-legal-y-fiscal) ══════════
            // Textos de la página anterior del sistema (sistema.juricorpvillanueva.com/residencial_legal_fisica).
            ['residencia', 'residencia.portada_imagen', 'Imagen de portada', 'image', '/img/portada/edificio-mariscal.jpg', 'Imagen ancha y horizontal.'],
            ['residencia', 'residencia.portada_etiqueta', 'Etiqueta', 'text', 'Extranjeros e inversionistas', null],
            ['residencia', 'residencia.portada_titulo', 'Título', 'text', 'Residencia Legal y Fiscal en Paraguay', null],
            ['residencia', 'residencia.portada_subtitulo', 'Subtítulo', 'textarea', 'Asesoría jurídica, patrimonial y migratoria integral para extranjeros, familias e inversionistas.', null],
            ['residencia', 'residencia.intro', 'Texto de presentación', 'textarea', 'Residencia temporal, cédula paraguaya, RUC y certificado fiscal. Acompañamiento legal profesional y transparente.', null],
            ['residencia', 'residencia.boton', 'Botón principal', 'text', 'Solicitar diagnóstico gratuito', 'Lleva al formulario de la página.'],
            ['residencia', 'residencia.servicios_titulo', 'Servicios: título', 'text', 'Servicios principales', null],
            ['residencia', 'residencia.servicios_texto', 'Servicios: texto', 'textarea', 'Te acompañamos paso a paso con asesoría integral en residencia, fiscalidad y gestión documental.', null],
            ['residencia', 'residencia.servicios', 'Servicios', 'textarea', "Residencia y Cédula | Tramitamos tu residencia temporal y cédula paraguaya con acompañamiento legal en cada etapa.\nAsesoría Fiscal y Societaria | Alta de RUC, planificación patrimonial y constitución de sociedades con estructura jurídica adecuada.\nGestión Internacional | Legalizaciones, apostillas, antecedentes, traducciones juradas e Interpol para tu expediente migratorio.\nIntegración Cultural y Educativa | Curso online de castellano, orientación legal y acompañamiento familiar para una integración completa.", 'Uno por línea: Título | descripción'],
            ['residencia', 'residencia.pasos_titulo', 'Pasos: título', 'text', 'Tu proceso en 5 pasos', null],
            ['residencia', 'residencia.pasos', 'Pasos', 'textarea', "Residencia temporal y cédula\nAlta fiscal (RUC) y orientación bancaria\nDocumentación y apostillas\nTrámites ante Migraciones e Interpol\nCertificado + Curso de integración", 'Uno por línea, en orden.'],
            ['residencia', 'residencia.duracion', 'Duración estimada', 'text', 'Duración estimada: 3–4 meses.', null],
            ['residencia', 'residencia.guia', 'Guía en PDF', 'file', null, 'Vacío: no se muestra el botón de descarga.'],
            ['residencia', 'residencia.guia_boton', 'Guía: texto del botón', 'text', 'Descargar guía en PDF', null],
            ['residencia', 'residencia.razones_titulo', '¿Por qué elegirnos?: título', 'text', '¿Por qué elegirnos?', null],
            ['residencia', 'residencia.razones', '¿Por qué elegirnos?: motivos', 'textarea', "Atención directa por abogados matriculados\nTransparencia total en costos y tiempos\nSoporte en español, inglés y portugués", 'Uno por línea.'],
            ['residencia', 'residencia.idiomas', 'Atención en idiomas: título', 'text', 'Atención personalizada en español, inglés y alemán', null],
            ['residencia', 'residencia.idiomas_texto', 'Atención en idiomas: texto', 'text', 'Hablamos tu idioma y entendemos tus necesidades.', null],
            ['residencia', 'residencia.asesora_foto', 'Asesora: foto', 'image', null, 'Retrato vertical. Vacío: se muestra la inicial.'],
            ['residencia', 'residencia.asesora_nombre', 'Asesora: nombre', 'text', 'Anna Müller', 'Vacío: no se muestra el recuadro de la asesora.'],
            ['residencia', 'residencia.asesora_cargo', 'Asesora: cargo', 'text', 'Asesora de Relaciones Internacionales – Deutschsprachige Betreuung', null],
            ['residencia', 'residencia.asesora_cita', 'Asesora: frase', 'textarea', 'Willkommen in Paraguay! Ich begleite Sie gemeinsam mit unserem Team durch den gesamten Prozess – legal, transparent und persönlich.', null],
            ['residencia', 'residencia.form_titulo', 'Formulario: título', 'text', 'Solicitá tu diagnóstico gratuito', null],
            ['residencia', 'residencia.form_texto', 'Formulario: texto', 'textarea', 'Contanos tu situación y te respondemos con los pasos a seguir.', null],
            ['residencia', 'residencia.motivos', 'Formulario: motivos de contacto', 'textarea', "Residencia / Cédula\nRUC / Fiscalidad\nEmpresa / Inversión\nOtro", 'Uno por línea.'],
            ['residencia', 'residencia.privacidad', 'Formulario: aviso de privacidad', 'textarea', 'Tu información será tratada con confidencialidad y conforme a la Ley de Protección de Datos Personales de Paraguay.', null],
            ['residencia', 'residencia.whatsapp_titulo', 'WhatsApp: título', 'text', '¿Preferís agendar una consulta?', null],
            ['residencia', 'residencia.whatsapp_texto', 'WhatsApp: texto', 'text', 'Escribinos directamente por WhatsApp.', null],
            ['residencia', 'residencia.whatsapp_mensaje', 'WhatsApp: mensaje inicial', 'text', 'Hola, quisiera información sobre residencia legal y fiscal en Paraguay.', 'Texto que aparece escrito al abrir WhatsApp.'],

            // ── Contacto ─────────────────────────────────────────────
            ['contacto', 'contacto.titulo', 'Título del formulario', 'text', 'Escríbanos su consulta', null],
            ['contacto', 'contacto.subtitulo', 'Texto del formulario', 'textarea', $a['sitio_contacto_texto'], null],
            ['contacto', 'contacto.oficina_titulo', 'Título de la dirección', 'text', 'Visítenos', null],
            ['contacto', 'contacto.direccion', 'Dirección', 'textarea', $direccion, null],
            ['contacto', 'contacto.telefonos', 'Teléfonos', 'text', $a['sitio_telefono'].' - '.$a['sitio_telefono_2'], 'Separados por guion. Ej: 071 208 538 - 071 209 454'],
            ['contacto', 'contacto.email', 'Correo', 'email', $a['sitio_email'], null],
            ['contacto', 'contacto.horario', 'Horario de atención', 'text', $a['sitio_horario'], null],
            ['contacto', 'contacto.mapa', 'Ubicación en el mapa', 'text', $a['sitio_mapa'], 'Dirección para buscar en Google Maps. Vacío: no se muestra el mapa.'],

            // ── Pie de página ────────────────────────────────────────
            ['pie', 'pie.suscripcion_titulo', 'Suscripción: título', 'text', 'Novedades jurídicas', null],
            ['pie', 'pie.suscripcion_texto', 'Suscripción: texto', 'text', 'Reciba nuestras novedades en su correo.', null],
        ];

        foreach ($fields as $i => [$section, $key, $label, $type, $value, $help]) {
            $content = Content::firstOrNew(['key' => $key]);
            $content->fill([
                'section' => $section,
                'label' => $label,
                'type' => $type,
                'help' => $help,
                'sort' => ($i + 1) * 10,
            ]);

            if (! $content->exists || blank($content->value)) {
                $content->value = $value;
            }

            $content->save();
        }
    }
}
