// CONFIGURACIÓN DEL SITIO — reemplazar por los datos reales de E&M
window.EM = {
  empresa: 'E&M Metal Industry',
  correo: 'ventas@em-ejemplo.pe',
  // Horario en hora de Lima. dia: 0 domingo … 6 sábado
  horario: { 1:[8,18], 2:[8,18], 3:[8,18], 4:[8,18], 5:[8,18], 6:[9,13] },
  // WhatsApp multiagente: un número por área (código de país + número, sin espacios)
  asesores: [
    { id:'ventas',   nombre:'Lucía Ramos',   area:'Ventas y cotizaciones', ayuda:'Precios, stock y pedidos',            tel:'51900000001' },
    { id:'tecnico',  nombre:'Diego Salas',   area:'Asesoría técnica',      ayuda:'Qué rueda conviene para tu equipo',  tel:'51900000002' },
    { id:'proyectos',nombre:'Marta Quispe',  area:'Proyectos e industria', ayuda:'Volumen, licitaciones y fabricantes', tel:'51900000003' },
    { id:'postventa',nombre:'Jorge Medina',  area:'Postventa',             ayuda:'Repuestos, cambios y garantías',      tel:'51900000004' }
  ]
};
