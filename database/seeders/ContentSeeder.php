<?php

namespace Database\Seeders;

use App\Models\Content;
use Illuminate\Database\Seeder;

/**
 * Campos editables del sitio de Juricorp Villanueva.
 *
 * Es seguro volver a ejecutarlo: actualiza la estructura (sección, etiqueta, tipo, ayuda, orden)
 * pero NUNCA cambia el valor de un campo que ya existe, ni siquiera si está vacío (lo editado
 * desde el panel se respeta). Solo los campos nuevos reciben su valor inicial.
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

            // ══════════ TEXTOS QUE ANTES ESTABAN FIJOS EN EL CÓDIGO ══════════
            // Valor por defecto = el texto que ya se veía, así nada cambia hasta que se edite.
            // En los textos cortos, si se dejan vacíos vuelve el texto por defecto.

            // ── Menú ──
            ['menu', 'menu.inicio', 'Inicio', 'text', 'Inicio', 'Vacío: no se muestra en el menú.'],
            ['menu', 'menu.nosotros', 'Nosotros', 'text', 'Nosotros', 'Vacío: no se muestra en el menú.'],
            ['menu', 'menu.areas', 'Áreas (desplegable)', 'text', 'Áreas', 'Las opciones salen de «Áreas de práctica». Vacío: no se muestra.'],
            ['menu', 'menu.servicios', 'Servicios (desplegable)', 'text', 'Servicios', 'Vacío: no se muestra.'],
            ['menu', 'menu.prepago', 'Servicios: prepago', 'text', 'Servicio jurídico prepago', 'Vacío: no se muestra.'],
            ['menu', 'menu.medicos', 'Servicios: médicos', 'text', 'Médicos y odontólogos', 'Vacío: no se muestra.'],
            ['menu', 'menu.blog', 'Blog', 'text', 'Blog', 'Vacío: no se muestra en el menú.'],
            ['menu', 'menu.articulos', 'Artículos', 'text', 'Artículos', 'Vacío: no se muestra en el menú.'],
            ['menu', 'menu.residencia', 'Residencia legal y fiscal', 'text', 'Residencia Legal y Fiscal', 'Vacío: no se muestra en el menú.'],
            ['menu', 'menu.olivos', 'Los Olivos: texto', 'text', 'Los Olivos', 'Vacío: no se muestra en el menú.'],
            ['menu', 'menu.olivos_enlace', 'Los Olivos: enlace', 'url', 'https://ruvicha-desarrollo-inmobiliario.com/', null],
            ['menu', 'menu.clientes', 'Área de clientes (desplegable)', 'text', 'Área de clientes', 'Vacío: no se muestra en el menú.'],
            ['menu', 'menu.ingresar', 'Área de clientes: ingresar', 'text', 'Ingresar', null],
            ['menu', 'menu.clientes_enlace', 'Área de clientes: enlace', 'url', 'https://sistema.juricorpvillanueva.com/login', null],
            ['menu', 'menu.contacto', 'Contacto', 'text', 'Contacto', 'Vacío: no se muestra en el menú.'],
            ['menu', 'menu.boton', 'Botón destacado: texto', 'text', 'Consultar', 'Vacío: no se muestra el botón.'],
            ['menu', 'menu.boton_enlace', 'Botón destacado: enlace', 'url', '#contacto', null],

            // ── Inicio ──
            ['portada', 'portada.garantias', 'Garantías bajo los botones', 'textarea', "Confidencialidad\nÉtica profesional\nAtención personalizada", 'Una por línea (hasta 6). Vacío: no se muestran.'],
            ['inicio', 'inicio.nosotros_boton', 'Nosotros: botón', 'text', 'Conozca al equipo', null],
            ['inicio', 'inicio.blog_enlace', 'Blog: enlace «ver todo»', 'text', 'Ver todo el blog', null],

            // ── Nosotros (también se usan en Inicio) ──
            ['nosotros', 'nosotros.mision_titulo', 'Misión: título', 'text', 'Misión', null],
            ['nosotros', 'nosotros.vision_titulo', 'Visión: título', 'text', 'Visión', null],
            ['nosotros', 'nosotros.valores_titulo', 'Valores: título', 'text', 'Valores', null],
            ['nosotros', 'nosotros.equipo_etiqueta', 'Equipo: etiqueta', 'text', 'Equipo', null],

            // ── Prepago ──
            ['prepago', 'prepago.condiciones_titulo', 'Condiciones: título', 'text', 'Condiciones', null],
            ['prepago', 'prepago.medicos_pregunta', 'Aviso para médicos: pregunta', 'text', '¿Es médico u odontólogo?', 'Vacío: no se muestra el aviso.'],
            ['prepago', 'prepago.medicos_enlace', 'Aviso para médicos: enlace', 'text', 'Conozca el plan para profesionales de la salud', null],

            // ── Página de cada área ──
            ['areas', 'areas.especialidades', 'Título de las sub-áreas', 'text', 'Especialidades', null],
            ['areas', 'areas.cta_titulo', 'Recuadro lateral: título', 'text', '¿Necesita asesoramiento en :area?', ':area se reemplaza por el nombre del área.'],
            ['areas', 'areas.cta_texto', 'Recuadro lateral: texto', 'text', 'Cuéntenos su caso; le responderemos a la brevedad.', null],
            ['areas', 'areas.cta_boton', 'Recuadro lateral: botón', 'text', 'Consultar ahora', null],
            ['areas', 'areas.otras', 'Título «otras áreas»', 'text', 'Otras áreas', null],

            // ── Contacto ──
            ['contacto', 'contacto.etiqueta', 'Etiqueta del formulario', 'text', 'Contacto', null],
            ['contacto', 'contacto.campo_nombre', 'Formulario: nombre', 'text', 'Nombre y apellido', null],
            ['contacto', 'contacto.campo_telefono', 'Formulario: teléfono', 'text', 'Teléfono', null],
            ['contacto', 'contacto.campo_email', 'Formulario: correo', 'text', 'Correo electrónico', null],
            ['contacto', 'contacto.campo_asunto', 'Formulario: asunto', 'text', 'Asunto', null],
            ['contacto', 'contacto.campo_mensaje', 'Formulario: consulta', 'text', 'Su consulta', null],
            ['contacto', 'contacto.boton', 'Formulario: botón', 'text', 'Enviar consulta', null],
            ['contacto', 'contacto.nota', 'Formulario: nota al pie', 'text', 'Su consulta es confidencial.', null],
            ['contacto', 'contacto.ok_titulo', 'Mensaje enviado: título', 'text', '¡Mensaje enviado!', null],
            ['contacto', 'contacto.ok_texto', 'Mensaje enviado: texto', 'text', 'Gracias por escribirnos, le responderemos a la brevedad.', null],
            ['contacto', 'contacto.como_llegar', 'Enlace «cómo llegar»', 'text', 'Cómo llegar', null],
            ['contacto', 'contacto.telefonos_titulo', 'Título de teléfonos y correo', 'text', 'Teléfonos y correo', null],
            ['contacto', 'contacto.horario_titulo', 'Título del horario', 'text', 'Horario de atención', null],

            // ── Pie de página ──
            ['pie', 'pie.areas_titulo', 'Columna de áreas: título', 'text', 'Áreas de práctica', null],
            ['pie', 'pie.contacto_titulo', 'Columna de contacto: título', 'text', 'Contacto', null],
            ['pie', 'pie.suscripcion_ok', 'Suscripción: mensaje de gracias', 'text', '¡Gracias por suscribirse!', null],
            ['pie', 'pie.suscripcion_campo', 'Suscripción: texto del campo', 'text', 'Su email', null],
            ['pie', 'pie.enlaces', 'Enlaces bajo la suscripción', 'textarea', "Servicio jurídico prepago | /servicios-juridicos\nMédicos y odontólogos | /medicos-y-odontologos\nBlog | /blog", 'Uno por línea: Texto | enlace'],

            // ── Botones y textos comunes ──
            ['textos', 'textos.ver_mas', 'Tarjetas de áreas: «ver más»', 'text', 'Ver más', null],
            ['textos', 'textos.plan_cobertura', 'Planes: ver cobertura', 'text', 'Ver cobertura completa', null],
            ['textos', 'textos.plan_detalles', 'Planes: ver detalles', 'text', 'Ver detalles', null],
            ['textos', 'textos.plan_boton', 'Planes: botón', 'text', 'Quiero este plan', null],
            ['textos', 'textos.leer_mas', 'Blog: «leer más»', 'text', 'Leer más', null],
            ['textos', 'textos.min_lectura', 'Blog: «min de lectura»', 'text', 'min de lectura', null],
            ['textos', 'textos.compartir', 'Compartir: título', 'text', 'Compartir', null],
            ['textos', 'textos.volver_blog', 'Blog: volver', 'text', 'Volver al blog', null],
            ['textos', 'textos.sigue_leyendo', 'Al final de una entrada: etiqueta', 'text', 'Sigue leyendo', null],
            ['textos', 'textos.otras_novedades', 'Al final de una entrada del blog: título', 'text', 'Otras novedades', null],
            ['textos', 'textos.blog_vacio_titulo', 'Blog sin entradas: título', 'text', 'Todavía no hay publicaciones', null],
            ['textos', 'textos.facebook_boton', 'Botón «síganos en Facebook»', 'text', 'Síganos en Facebook', null],

            // ── Artículos ──
            ['articulos', 'articulos.etiqueta_tarjeta', 'Tarjeta: etiqueta', 'text', 'Artículo jurídico', null],
            ['articulos', 'articulos.leer', 'Tarjeta: «leer»', 'text', 'Leer', null],
            ['articulos', 'articulos.sin_opiniones', 'Tarjeta: sin opiniones', 'text', 'Sin opiniones aún', null],
            ['articulos', 'articulos.vacio_titulo', 'Sin artículos: título', 'text', 'Todavía no hay artículos', null],
            ['articulos', 'articulos.documento_titulo', 'Documento: título', 'text', 'Leer el artículo completo', null],
            ['articulos', 'articulos.documento_boton', 'Documento: botón lateral', 'text', 'Descargar documento', null],
            ['articulos', 'articulos.opiniones_titulo', 'Opiniones: título', 'text', 'Opiniones', null],
            ['articulos', 'articulos.opiniones_vacio', 'Opiniones: sin comentarios', 'text', 'Todavía no hay opiniones. Sea el primero en comentar.', null],
            ['articulos', 'articulos.form_titulo', 'Formulario: título', 'text', 'Deje su opinión', null],
            ['articulos', 'articulos.form_calificacion', 'Formulario: calificación', 'text', 'Calificación', null],
            ['articulos', 'articulos.form_nombre', 'Formulario: nombre', 'text', 'Nombre', null],
            ['articulos', 'articulos.form_comentario', 'Formulario: comentario', 'text', 'Comentario', null],
            ['articulos', 'articulos.form_boton', 'Formulario: botón', 'text', 'Enviar opinión', null],
            ['articulos', 'articulos.form_nota', 'Formulario: aviso', 'text', 'Su nombre y comentario serán públicos. No incluya datos de casos personales.', null],
            ['articulos', 'articulos.ok_titulo', 'Opinión enviada: título', 'text', '¡Gracias por su opinión!', null],
            ['articulos', 'articulos.ok_texto', 'Opinión enviada: texto', 'text', 'Su comentario fue enviado.', null],
            ['articulos', 'articulos.cta_titulo', 'Recuadro lateral: título', 'text', '¿Necesita asesoramiento?', null],
            ['articulos', 'articulos.cta_texto', 'Recuadro lateral: texto', 'text', 'Consulte su caso con nuestros profesionales.', null],
            ['articulos', 'articulos.cta_boton', 'Recuadro lateral: botón', 'text', 'Consultar', null],
            ['articulos', 'articulos.volver', 'Volver a la lista', 'text', 'Volver a artículos', null],
            ['articulos', 'articulos.otros', 'Al final: título', 'text', 'Otros artículos', null],

            // ── Residencia ──
            ['residencia', 'residencia.pasos_etiqueta', 'Pasos: etiqueta', 'text', 'Cómo trabajamos', null],
            ['residencia', 'residencia.form_etiqueta', 'Formulario: etiqueta', 'text', 'Diagnóstico gratuito', null],
            ['residencia', 'residencia.campo_nombre', 'Formulario: nombre', 'text', 'Nombre completo', null],
            ['residencia', 'residencia.campo_pais', 'Formulario: país', 'text', 'País de origen', null],
            ['residencia', 'residencia.campo_email', 'Formulario: email', 'text', 'Email', null],
            ['residencia', 'residencia.campo_telefono', 'Formulario: teléfono', 'text', 'Teléfono / WhatsApp', null],
            ['residencia', 'residencia.campo_motivo', 'Formulario: motivo', 'text', 'Motivo del contacto', null],
            ['residencia', 'residencia.campo_motivo_vacio', 'Formulario: opción vacía del motivo', 'text', 'Seleccioná una opción', null],
            ['residencia', 'residencia.campo_mensaje', 'Formulario: mensaje', 'text', 'Mensaje', null],
            ['residencia', 'residencia.consentimiento', 'Formulario: casilla de consentimiento', 'text', 'Acepto que mis datos se usen para responder esta solicitud.', null],
            ['residencia', 'residencia.form_boton', 'Formulario: botón', 'text', 'Enviar solicitud', null],
            ['residencia', 'residencia.ok_titulo', 'Solicitud enviada: título', 'text', '¡Solicitud enviada!', null],
            ['residencia', 'residencia.ok_texto', 'Solicitud enviada: texto', 'text', 'Nos pondremos en contacto a la brevedad.', null],
            ['residencia', 'residencia.whatsapp_boton', 'WhatsApp: botón', 'text', 'Contactar por WhatsApp', null],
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

            // Solo los campos nuevos reciben el valor inicial: un campo que se vació a propósito
            // en el panel (por ejemplo, para ocultar una opción del menú) queda vacío.
            if (! $content->exists) {
                $content->value = $value;
            }

            $content->save();
        }
    }
}
