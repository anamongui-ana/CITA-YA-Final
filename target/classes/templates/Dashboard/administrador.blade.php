<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image" href="{{ asset('Assets/IMG/logotipo.png') }}">
    <title>Dashboard Administrador - Cita Ya</title>
    <style>
        * {
            font-family: arial, sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: #f8f9fa;
            padding-top: 80px;
        }

        /* Header */
        header {
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
            background-color: #fff;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .container_header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 2rem;
        }

        .logo {
            width: 4rem;
            height: 4rem;
        }

        .brand-text {
            font-size: 1.8rem;
            font-weight: bold;
            color: #6366f1;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .profile_dropdown {
            position: relative;
            display: inline-block;
        }

        .profile_button {
            background-color: #6366f1;
            color: white;
            padding: 0.7rem 1.5rem;
            border: none;
            border-radius: 0.5rem;
            cursor: pointer;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.2s;
        }

        .profile_button:hover {
            background-color: #4f46e5;
        }

        .dropdown_content {
            display: none;
            position: absolute;
            right: 0;
            background-color: white;
            min-width: 200px;
            box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
            z-index: 1001;
            border-radius: 0.5rem;
            overflow: hidden;
        }

        .dropdown_content.show {
            display: block;
        }

        .dropdown_item {
            color: #333;
            padding: 12px 16px;
            text-decoration: none;
            display: block;
            transition: background-color 0.2s;
            cursor: pointer;
            border: none;
            background: none;
            width: 100%;
            text-align: left;
        }

        .dropdown_item:hover {
            background-color: #f1f1f1;
        }

        /* Main Container */
        .container_main {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem;
        }

        /* Welcome Section */
        .welcome_section {
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            color: white;
            padding: 2rem;
            border-radius: 1rem;
            margin-bottom: 2rem;
            text-align: center;
        }

        .welcome_title {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
            text-shadow: 1px 1px 10px rgba(0, 0, 0, 0.3);
        }

        .welcome_subtitle {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        /* Stats Cards */
        .stats_container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat_card {
            background: white;
            padding: 1.5rem;
            border-radius: 1rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: transform 0.2s;
            cursor: pointer;
        }

        .stat_card:hover {
            transform: translateY(-5px);
        }

        .stat_card.primary {
            background: linear-gradient(135deg, #6366f1, #4f46e5);
            color: white;
        }

        .stat_card.success {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
        }

        .stat_card.warning {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: white;
        }

        .stat_card.danger {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
        }

        .stat_card.info {
            background: linear-gradient(135deg, #06b6d4, #0891b2);
            color: white;
        }

        .stat_number {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }

        .stat_label {
            font-size: 0.9rem;
            opacity: 0.8;
        }

        /* Navigation Tabs */
        .nav_tabs {
            display: flex;
            background: white;
            border-radius: 1rem;
            padding: 0.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            overflow-x: auto;
        }

        .nav_tab {
            flex: 1;
            padding: 1rem;
            text-align: center;
            background: transparent;
            border: none;
            border-radius: 0.5rem;
            cursor: pointer;
            font-weight: bold;
            color: #6b7280;
            transition: all 0.2s;
            white-space: nowrap;
            min-width: 120px;
        }

        .nav_tab.active {
            background: linear-gradient(135deg, #6366f1, #4f46e5);
            color: white;
        }

        .nav_tab:hover:not(.active) {
            background: #f3f4f6;
        }

        /* Content Sections */
        .content_section {
            display: none;
            background: white;
            border-radius: 1rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .content_section.active {
            display: block;
        }

        .section_header {
            padding: 1.5rem;
            background: linear-gradient(135deg, #f8fafc, #e2e8f0);
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .section_title {
            font-size: 1.3rem;
            color: #6366f1;
            font-weight: bold;
        }

        .filters_container {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            align-items: center;
        }

        .filter_group {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .filter_input,
        .filter_select {
            padding: 0.5rem;
            border: 1px solid #d1d5db;
            border-radius: 0.375rem;
            font-size: 0.9rem;
            min-width: 120px;
        }

        .filter_input:focus,
        .filter_select:focus {
            outline: none;
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        }

        .btn {
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 0.375rem;
            cursor: pointer;
            font-size: 0.9rem;
            font-weight: bold;
            transition: all 0.2s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn_primary {
            background: #6366f1;
            color: white;
        }

        .btn_primary:hover {
            background: #4f46e5;
        }

        .btn_success {
            background: #10b981;
            color: white;
        }

        .btn_success:hover {
            background: #059669;
        }

        .btn_warning {
            background: #f59e0b;
            color: white;
        }

        .btn_warning:hover {
            background: #d97706;
        }

        .btn_danger {
            background: #ef4444;
            color: white;
        }

        .btn_danger:hover {
            background: #dc2626;
        }

        .btn_info {
            background: #06b6d4;
            color: white;
        }

        .btn_info:hover {
            background: #0891b2;
        }

        .btn_secondary {
            background: #6b7280;
            color: white;
        }

        .btn_secondary:hover {
            background: #4b5563;
        }

        .btn_small {
            padding: 0.3rem 0.6rem;
            font-size: 0.8rem;
        }

        /* Tables */
        .table_container {
            overflow-x: auto;
            max-height: 500px;
            overflow-y: auto;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.9rem;
        }

        .table th,
        .table td {
            padding: 0.75rem;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
            white-space: nowrap;
        }

        .table th {
            background-color: #6366f1;
            color: white;
            font-weight: bold;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .table tr:hover {
            background-color: #f8fafc;
        }

        .table td {
            max-width: 200px;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* Status badges */
        .status_badge {
            padding: 0.3rem 0.8rem;
            border-radius: 1rem;
            font-size: 0.8rem;
            font-weight: bold;
        }

        .status_active {
            background-color: #10b981;
            color: white;
        }

        .status_inactive {
            background-color: #6b7280;
            color: white;
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 2000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }

        .modal.show {
            display: block;
        }

        .modal_content {
            background-color: white;
            margin: 3% auto;
            padding: 0;
            border-radius: 1rem;
            width: 90%;
            max-width: 800px;
            max-height: 85vh;
            overflow-y: auto;
        }

        .modal_header {
            padding: 1.5rem;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: white;
            border-radius: 1rem 1rem 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal_body {
            padding: 1.5rem;
        }

        .modal_footer {
            padding: 1rem 1.5rem;
            border-top: 1px solid #e2e8f0;
            text-align: right;
        }

        .close {
            color: white;
            font-size: 2rem;
            font-weight: bold;
            cursor: pointer;
            background: none;
            border: none;
        }

        .close:hover {
            opacity: 0.7;
        }

        /* Form styles */
        .form_group {
            margin-bottom: 1rem;
        }

        .form_label {
            display: block;
            font-weight: bold;
            color: #6366f1;
            margin-bottom: 0.5rem;
        }

        .form_input,
        .form_select,
        .form_textarea {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #d1d5db;
            border-radius: 0.375rem;
            font-size: 1rem;
            transition: border-color 0.2s;
        }

        .form_textarea {
            min-height: 100px;
            resize: vertical;
        }

        .form_input:focus,
        .form_select:focus,
        .form_textarea:focus {
            outline: none;
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        }

        /* Info grid */
        .info_grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
        }

        .info_item {
            padding: 0.5rem 0;
        }

        .info_label {
            font-weight: bold;
            color: #6366f1;
        }

        /* Empty states */
        .empty_state {
            text-align: center;
            padding: 3rem;
            color: #6b7280;
        }

        .empty_icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        /* Quick Actions */
        .quick_actions {
            background: white;
            border-radius: 1rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        .actions_grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }

        .action_card {
            background: linear-gradient(135deg, #f8fafc, #e2e8f0);
            border: 2px solid #e2e8f0;
            border-radius: 0.75rem;
            padding: 1.5rem;
            text-align: center;
            transition: all 0.2s;
            cursor: pointer;
            text-decoration: none;
            color: #6366f1;
        }

        .action_card:hover {
            border-color: #6366f1;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(99, 102, 241, 0.2);
        }

        .action_icon {
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }

        .action_title {
            font-weight: bold;
            margin-bottom: 0.3rem;
        }

        .action_desc {
            font-size: 0.8rem;
            color: #6b7280;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .container_main {
                padding: 1rem;
            }

            .welcome_title {
                font-size: 2rem;
            }

            .stats_container {
                grid-template-columns: 1fr;
            }

            .nav_tabs {
                overflow-x: scroll;
            }

            .section_header {
                flex-direction: column;
                align-items: flex-start;
            }

            .filters_container {
                width: 100%;
                flex-direction: column;
                align-items: stretch;
            }

            .filter_input,
            .filter_select {
                min-width: auto;
            }

            .modal_content {
                width: 95%;
                margin: 5% auto;
            }

            .actions_grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<header>
    <div class="container_header">
        <img class="logo" src="{{ asset('Assets/IMG/logo.png') }}" alt="Cita Ya Logo">
        
        <div class="profile_dropdown">
            <button class="profile_button" onclick="toggleDropdown()">
                <i class="fas fa-user-cog"></i>
                Admin {{ $administrador->nombre }} {{ $administrador->apellido }} ▼
            </button>
            <div class="dropdown_content" id="profileDropdown">
                <button class="dropdown_item" onclick="openProfileModal()">Mi Perfil</button>
                <hr style="margin: 0;">
                <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                    @csrf
                    <button type="submit" class="dropdown_item">Cerrar Sesión</button>
                </form>
            </div>
        </div>
    </div>
</header>

<div class="container_main">
    <!-- Welcome Section -->
    <div class="welcome_section">
        <h1 class="welcome_title">Admin {{ $administrador->nombre }} {{ $administrador->apellido }}</h1>
        <p class="welcome_subtitle">Dashboard Administrativo - Sistema Cita Ya</p>
    </div>

    <!-- Stats Cards -->
    <div class="stats_container">
        <div class="stat_card primary" onclick="showSection('pacientes')">
            <div class="stat_number">{{ $totalPacientes }}</div>
            <div class="stat_label">Pacientes</div>
        </div>
        <div class="stat_card success" onclick="showSection('medicos')">
            <div class="stat_number">{{ $totalMedicos }}</div>
            <div class="stat_label">Médicos</div>
        </div>
        <div class="stat_card warning" onclick="showSection('agendamientos')">
            <div class="stat_number">{{ $totalCitas }}</div>
            <div class="stat_label">Citas</div>
        </div>
        <div class="stat_card info" onclick="showSection('historiales')">
            <div class="stat_number">{{ $totalAdmins }}</div>
            <div class="stat_label">Administradores</div>
        </div>
        <div class="stat_card danger">
            <div class="stat_number">{{ $citasHoy }}</div>
            <div class="stat_label">Citas Hoy</div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="quick_actions">
        <h3 style="color: #6366f1; margin-bottom: 1rem;">Acciones Rápidas</h3>
        <div class="actions_grid">
            <a href="{{ route('pacientes.create') }}" class="action_card">
                <div class="action_icon">👥</div>
                <div class="action_title">Nuevo Paciente</div>
                <div class="action_desc">Registrar paciente</div>
            </a>
            <a href="{{ route('medicos.create') }}" class="action_card">
                <div class="action_icon">👨‍⚕️</div>
                <div class="action_title">Nuevo Médico</div>
                <div class="action_desc">Registrar médico</div>
            </a>
            <a href="{{ route('agendamientos.create') }}" class="action_card">
                <div class="action_icon">📅</div>
                <div class="action_title">Nueva Cita</div>
                <div class="action_desc">Agendar cita</div>
            </a>
            <a href="{{ route('administradores.create') }}" class="action_card">
                <div class="action_icon">🛡️</div>
                <div class="action_title">Nuevo Admin</div>
                <div class="action_desc">Crear administrador</div>
            </a>
        </div>
    </div>

    <!-- Navigation Tabs -->
    <div class="nav_tabs">
        <button class="nav_tab active" onclick="showSection('pacientes')" id="tab-pacientes">
            👥 Pacientes
        </button>
        <button class="nav_tab" onclick="showSection('medicos')" id="tab-medicos">
            👨‍⚕️ Médicos
        </button>
        <button class="nav_tab" onclick="showSection('agendamientos')" id="tab-agendamientos">
            📅 Citas
        </button>
        <button class="nav_tab" onclick="showSection('historiales')" id="tab-historiales">
            📋 Historiales
        </button>
        <button class="nav_tab" onclick="showSection('administradores')" id="tab-administradores">
            🛡️ Administradores
        </button>
    </div>

    <!-- Pacientes Section -->
    <div class="content_section active" id="section-pacientes">
        <div class="section_header">
            <h3 class="section_title">Gestión de Pacientes</h3>
            <div class="filters_container">
                <div class="filter_group">
                    <label>Buscar:</label>
                    <input type="text" class="filter_input" placeholder="Nombre, documento..." id="searchPacientes" onkeyup="filterTable('pacientes')">
                </div>
                <a href="{{ route('pacientes.create') }}" class="btn btn_success">
                    + Nuevo Paciente
                </a>
            </div>
        </div>
        <div class="table_container">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Documento</th>
                        <th>Nombre Completo</th>
                        <th>Género</th>
                        <th>Fecha Nacimiento</th>
                        <th>Teléfono</th>
                        <th>Correo</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="pacientesTableBody">
                    <!-- Los datos se llenan dinámicamente desde el controlador -->
                </tbody>
            </table>
        </div>
    </div>

    <!-- Médicos Section -->
    <div class="content_section" id="section-medicos">
        <div class="section_header">
            <h3 class="section_title">Gestión de Médicos</h3>
            <div class="filters_container">
                <div class="filter_group">
                    <label>Buscar:</label>
                    <input type="text" class="filter_input" placeholder="Nombre, especialidad..." id="searchMedicos" onkeyup="filterTable('medicos')">
                </div>
                <a href="{{ route('medicos.create') }}" class="btn btn_success">
                    + Nuevo Médico
                </a>
            </div>
        </div>
        <div class="table_container">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Documento</th>
                        <th>Nombre Completo</th>
                        <th>Especialidad</th>
                        <th>Teléfono</th>
                        <th>Correo</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="medicosTableBody">
                    <!-- Los datos se llenan dinámicamente desde el controlador -->
                </tbody>
            </table>
        </div>
    </div>

    <!-- Agendamientos Section -->
    <div class="content_section" id="section-agendamientos">
        <div class="section_header">
            <h3 class="section_title">Gestión de Citas</h3>
            <div class="filters_container">
                <div class="filter_group">
                    <label>Buscar:</label>
                    <input type="text" class="filter_input" placeholder="Paciente, médico..." id="searchAgendamientos" onkeyup="filterTable('agendamientos')">
                </div>
                <a href="{{ route('agendamientos.create') }}" class="btn btn_success">
                    + Nueva Cita
                </a>
            </div>
        </div>
        <div class="table_container">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tipo de Cita</th>
                        <th>Fecha</th>
                        <th>Hora</th>
                        <th>Paciente</th>
                        <th>Médico</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="agendamientosTableBody">
                    <!-- Los datos se llenan dinámicamente desde el controlador -->
                </tbody>
            </table>
        </div>
    </div>

    <!-- Historiales Section -->
    <div class="content_section" id="section-historiales">
        <div class="section_header">
            <h3 class="section_title">Gestión de Historiales Clínicos</h3>
            <div class="filters_container">
                <div class="filter_group">
                    <label>Buscar:</label>
                    <input type="text" class="filter_input" placeholder="Paciente, médico..." id="searchHistoriales" onkeyup="filterTable('historiales')">
                </div>
                <a href="{{ route('historiales.create') }}" class="btn btn_success">
                    + Nuevo Historial
                </a>
            </div>
        </div>
        <div class="table_container">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Fecha Creación</th>
                        <th>Paciente</th>
                        <th>Médico</th>
                        <th>Diagnóstico</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="historialesTableBody">
                    <!-- Los datos se llenan dinámicamente desde el controlador -->
                </tbody>
            </table>
        </div>
    </div>

    <!-- Administradores Section -->
    <div class="content_section" id="section-administradores">
        <div class="section_header">
            <h3 class="section_title">Gestión de Administradores</h3>
            <div class="filters_container">
                <div class="filter_group">
                    <label>Buscar:</label>
                    <input type="text" class="filter_input" placeholder="Nombre, documento..." id="searchAdministradores" onkeyup="filterTable('administradores')">
                </div>
                <a href="{{ route('administradores.create') }}" class="btn btn_success">
                    + Nuevo Administrador
                </a>
            </div>
        </div>
        <div class="table_container">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Documento</th>
                        <th>Nombre Completo</th>
                        <th>Género</th>
                        <th>Teléfono</th>
                        <th>Correo</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="administradoresTableBody">
                    <!-- Los datos se llenan dinámicamente desde el controlador -->
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Ver Perfil Admin -->
<div class="modal" id="profileModal">
    <div class="modal_content">
        <div class="modal_header">
            <h5>Mi Perfil de Administrador</h5>
            <button class="close" onclick="closeModal('profileModal')">&times;</button>
        </div>
        <div class="modal_body">
            <div class="info_grid">
                <div class="info_item">
                    <span class="info_label">Nombre:</span>
                    <p id="profile_nombre">{{ $administrador->nombre }}</p>
                </div>
                <div class="info_item">
                    <span class="info_label">Apellido:</span>
                    <p id="profile_apellido">{{ $administrador->apellido }}</p>
                </div>
                <div class="info_item">
                    <span class="info_label">Tipo Documento:</span>
                    <p>{{ $administrador->tipo_doc }}</p>
                </div>
                <div class="info_item">
                    <span class="info_label">Número Documento:</span>
                    <p>{{ $administrador->numero_doc }}</p>
                </div>
                <div class="info_item">
                    <span class="info_label">Género:</span>
                    <p>{{ $administrador->genero }}</p>
                </div>
                <div class="info_item">
                    <span class="info_label">Teléfono:</span>
                    <p>{{ $administrador->telefono ?? 'No especificado' }}</p>
                </div>
                <div class="info_item">
                    <span class="info_label">Correo:</span>
                    <p id="profile_email">{{ $administrador->correo }}</p>
                </div>
                <div class="info_item">
                    <span class="info_label">Rol:</span>
                    <p>Administrador</p>
                </div>
            </div>
        </div>
        <div class="modal_footer">
            <button class="btn btn_primary" onclick="openEditModal(); closeModal('profileModal');">Editar Información</button>
            <button class="btn btn_secondary" onclick="closeModal('profileModal')">Cerrar</button>
        </div>
    </div>
</div>

<!-- Modal Editar Perfil Admin -->
<div class="modal" id="editModal">
    <div class="modal_content">
        <div class="modal_header">
            <h5>Editar Mi Información</h5>
            <button class="close" onclick="closeModal('editModal')">&times;</button>
        </div>
        <form id="editProfileForm">
            <div class="modal_body">
                <div class="info_grid">
                    <div class="form_group">
                        <label class="form_label" for="edit_nombre">Nombre:</label>
                        <input type="text" id="edit_nombre" name="nombre" class="form_input" value="{{ $administrador->nombre }}" required>
                    </div>
                    <div class="form_group">
                        <label class="form_label" for="edit_apellido">Apellido:</label>
                        <input type="text" id="edit_apellido" name="apellido" class="form_input" value="{{ $administrador->apellido }}" required>
                    </div>
                    <div class="form_group">
                        <label class="form_label" for="edit_tipo_doc">Tipo Documento:</label>
                        <select id="edit_tipo_doc" name="tipo_doc" class="form_select" required>
                            <option value="CC" {{ $administrador->tipo_doc == 'CC' ? 'selected' : '' }}>Cédula de Ciudadanía</option>
                            <option value="CE" {{ $administrador->tipo_doc == 'CE' ? 'selected' : '' }}>Cédula de Extranjería</option>
                            <option value="TI" {{ $administrador->tipo_doc == 'TI' ? 'selected' : '' }}>Tarjeta de Identidad</option>
                            <option value="PP" {{ $administrador->tipo_doc == 'PP' ? 'selected' : '' }}>Pasaporte</option>
                        </select>
                    </div>
                    <div class="form_group">
                        <label class="form_label" for="edit_numero_doc">Número Documento:</label>
                        <input type="text" id="edit_numero_doc" name="numero_doc" class="form_input" value="{{ $administrador->numero_doc }}" required>
                    </div>
                    <div class="form_group">
                        <label class="form_label" for="edit_genero">Género:</label>
                        <select id="edit_genero" name="genero" class="form_select" required>
                            <option value="M" {{ $administrador->genero == 'M' ? 'selected' : '' }}>Masculino</option>
                            <option value="F" {{ $administrador->genero == 'F' ? 'selected' : '' }}>Femenino</option>
                            <option value="Otro" {{ $administrador->genero == 'Otro' ? 'selected' : '' }}>Otro</option>
                        </select>
                    </div>
                    <div class="form_group">
                        <label class="form_label" for="edit_telefono">Teléfono:</label>
                        <input type="text" id="edit_telefono" name="telefono" class="form_input" value="{{ $administrador->telefono ?? '' }}">
                    </div>
                    <div class="form_group">
                        <label class="form_label" for="edit_correo">Correo:</label>
                        <input type="email" id="edit_correo" name="correo" class="form_input" value="{{ $administrador->correo }}" required>
                    </div>
                    <div class="form_group">
                        <label class="form_label" for="edit_contraseña">Nueva Contraseña (opcional):</label>
                        <input type="password" id="edit_contraseña" name="contraseña" class="form_input" placeholder="Dejar en blanco para mantener la actual">
                    </div>
                    <div class="form_group">
                        <label class="form_label" for="edit_contraseña_confirmation">Confirmar Nueva Contraseña:</label>
                        <input type="password" id="edit_contraseña_confirmation" name="contraseña_confirmation" class="form_input" placeholder="Solo si cambias la contraseña">
                    </div>
                </div>
            </div>
            <div class="modal_footer">
                <button type="submit" class="btn btn_primary">Guardar Cambios</button>
                <button type="button" class="btn btn_secondary" onclick="closeModal('editModal')">Cancelar</button>
            </div>
        </form>
    </div>
</div>

<script>
// Variables globales
let currentSection = 'pacientes';

// Toggle dropdown
function toggleDropdown() {
    document.getElementById("profileDropdown").classList.toggle("show");
}

// Close dropdown when clicking outside
window.onclick = function(event) {
    if (!event.target.matches('.profile_button')) {
        var dropdowns = document.getElementsByClassName("dropdown_content");
        for (var i = 0; i < dropdowns.length; i++) {
            var openDropdown = dropdowns[i];
            if (openDropdown.classList.contains('show')) {
                openDropdown.classList.remove('show');
            }
        }
    }

    // Close modal when clicking outside
    var modals = document.getElementsByClassName('modal');
    for (var i = 0; i < modals.length; i++) {
        if (event.target == modals[i]) {
            modals[i].classList.remove('show');
        }
    }
}

// Modal functions
function openProfileModal() {
    document.getElementById('profileModal').classList.add('show');
    closeDropdown();
}

function openEditModal() {
    document.getElementById('editModal').classList.add('show');
    closeDropdown();
}

function closeModal(modalId) {
    document.getElementById(modalId).classList.remove('show');
}

function closeDropdown() {
    document.getElementById("profileDropdown").classList.remove("show");
}

// Navigation functions
function showSection(section) {
    // Ocultar todas las secciones
    document.querySelectorAll('.content_section').forEach(el => {
        el.classList.remove('active');
    });
    
    // Quitar clase active de todos los tabs
    document.querySelectorAll('.nav_tab').forEach(el => {
        el.classList.remove('active');
    });
    
    // Mostrar sección seleccionada
    document.getElementById(`section-${section}`).classList.add('active');
    document.getElementById(`tab-${section}`).classList.add('active');
    
    currentSection = section;
    loadSectionData(section);
}

// Filtrar tablas en tiempo real
function filterTable(tableName) {
    const searchInput = document.getElementById(`search${capitalize(tableName)}`);
    const filter = searchInput.value.toLowerCase();
    const tbody = document.getElementById(`${tableName}TableBody`);
    const rows = tbody.querySelectorAll('tr');

    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        if (text.includes(filter)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

function capitalize(string) {
    return string.charAt(0).toUpperCase() + string.slice(1);
}

// Cargar datos de cada sección
function loadSectionData(section) {
    const tbody = document.getElementById(`${section}TableBody`);
    
    // Mostrar loading
    tbody.innerHTML = `
        <tr>
            <td colspan="8" class="text-center">
                <div class="empty_state">
                    <div class="empty_icon">⏳</div>
                    <p>Cargando datos...</p>
                </div>
            </td>
        </tr>
    `;

    // Hacer petición AJAX para cargar datos
    fetch(`/${section}`)
        .then(response => response.text())
        .then(html => {
            // Extraer las filas de la tabla del HTML devuelto
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            const rows = doc.querySelectorAll('tbody tr');
            
            if (rows.length > 0) {
                tbody.innerHTML = '';
                rows.forEach(row => {
                    // Modificar los botones para que usen las rutas correctas
                    updateRowButtons(row, section);
                    tbody.appendChild(row.cloneNode(true));
                });
            } else {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="8" class="text-center">
                            <div class="empty_state">
                                <div class="empty_icon">📋</div>
                                <p>No hay registros disponibles</p>
                            </div>
                        </td>
                    </tr>
                `;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            tbody.innerHTML = `
                <tr>
                    <td colspan="8" class="text-center">
                        <div class="empty_state">
                            <div class="empty_icon">⚠️</div>
                            <p>Error al cargar los datos</p>
                            <button class="btn btn_primary" onclick="loadSectionData('${section}')">
                                Reintentar
                            </button>
                        </div>
                    </td>
                </tr>
            `;
        });
}

// Actualizar botones de las filas
function updateRowButtons(row, section) {
    const actionButtons = row.querySelector('td:last-child');
    if (actionButtons) {
        const buttons = actionButtons.querySelectorAll('a, button');
        buttons.forEach(button => {
            if (button.textContent.includes('Ver') || button.classList.contains('btn-info')) {
                button.onclick = function() {
                    const id = this.closest('tr').dataset.id || this.getAttribute('data-id');
                    window.location.href = `/${section}/${id}`;
                };
            } else if (button.textContent.includes('Editar') || button.classList.contains('btn-warning')) {
                button.onclick = function() {
                    const id = this.closest('tr').dataset.id || this.getAttribute('data-id');
                    window.location.href = `/${section}/${id}/edit`;
                };
            } else if (button.textContent.includes('Eliminar') || button.classList.contains('btn-danger')) {
                button.onclick = function() {
                    const id = this.closest('tr').dataset.id || this.getAttribute('data-id');
                    const name = this.getAttribute('data-name') || 'este registro';
                    deleteItem(section, id, name);
                };
            }
        });
    }
}

// Función para eliminar elementos
function deleteItem(section, id, name) {
    if (confirm(`¿Estás seguro de que deseas eliminar ${name}? Esta acción no se puede deshacer.`)) {
        const formData = new FormData();
        formData.append('_token', '{{ csrf_token() }}');
        formData.append('_method', 'DELETE');

        fetch(`/${section}/${id}`, {
            method: 'POST',
            body: formData
        })
        .then(response => {
            if (response.ok) {
                alert('Elemento eliminado exitosamente');
                loadSectionData(section);
            } else {
                alert('Error al eliminar el elemento');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error al eliminar el elemento');
        });
    }
}

// Handle edit profile form submission
document.getElementById('editProfileForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch('/admin/profile/update', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Perfil actualizado exitosamente');
            closeModal('editModal');
            
            // Update the profile display
            document.getElementById('profile_nombre').textContent = formData.get('nombre');
            document.getElementById('profile_apellido').textContent = formData.get('apellido');
            document.getElementById('profile_email').textContent = formData.get('correo');
            
            // Update header
            document.querySelector('.profile_button').innerHTML = `<i class="fas fa-user-cog"></i> Admin ${formData.get('nombre')} ${formData.get('apellido')} ▼`;
        } else {
            alert('Error al actualizar el perfil: ' + (data.message || 'Error desconocido'));
            if (data.errors) {
                console.error('Errores de validación:', data.errors);
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error al actualizar el perfil');
    });
});

// Inicialización
document.addEventListener('DOMContentLoaded', function() {
    // Cargar datos de la sección inicial
    loadSectionData('pacientes');
});
</script>

</body>
</html>