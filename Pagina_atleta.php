    <?php
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);

    // O restante do seu código PHP...

        session_start();
        // Ativa a exibição de erros PHP para depuração. REMOVA ou COMENTE em produção!
        error_reporting(E_ALL);
        ini_set('display_errors', 1);

        if (!isset($_SESSION['user_id'])) {
            echo "Usuário não autenticado.";
            // Redirecionar para a página de login se não estiver autenticado
            // header("Location: login.php"); // Substitua login.php pela sua página de login
            exit;
        }
        $user_id = $_SESSION['user_id'] ?? null;    

        echo "<script>console.log('user_id PHP: " . $user_id . "');</script>";
        
    ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil do Atleta</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap');

        :root {
            --primary-color: rgb(255, 251, 0);
            --secondary-color: #262626;
            --background-light: #fafafa;
            --border-color: #dbdbdb;
            --text-light: #8e8e8e;
            --container-padding: 20px;
            --add-post-bg: rgb(255, 255, 255);

            /* Novas variáveis para inputs */
            --input-bg: #ffffff;
            --input-border: #ccc;
            --input-focus-border: var(--primary-color);
            --input-placeholder: #a0a0a0;
            --input-text-color: var(--secondary-color);
            --like-color: #ff4a4a; /* Cor para o coração de like */
            --danger-color: #dc3545; /* Cor para ações de exclusão */
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Roboto', sans-serif;
        }

        body {
            background-color: var(--background-light);
            min-height: 100vh;
            display: block;
        }

        .profile-container {
            width: 100%;
            max-width: none;
            border-radius: 0;
            padding: 0;
            box-shadow: none;
            margin-top: 0;
            min-height: 100vh;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 40px;    
            background-color: black;
            border-bottom: 1px solid var(--border-color);
            width: 100%;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            margin-bottom: 0;
            min-height: 85px;
            overflow: hidden;
        }

        .page-header .header-left-group {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .page-header .logo img {
            height: 100%;
            max-height: 200px;
            width: auto;
            object-fit: contain;
        }

        .page-header h1 {
            font-size: 1.8em;
            color: rgb(238, 255, 0);
            margin: 0;
        }

        .btn-voltar {
            background-color: black;
            color: white;
            border: 2px solid var(--primary-color);
            padding: 15px 20px;
            border-radius: 5px;
            font-weight: 500;
            text-decoration: none;
            cursor: pointer;
            transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease;
        }

        .btn-voltar:hover {
            background-color: var(--primary-color);
            color: black;
            border-color: black;
        }

        .profile-header {
            display: flex;
            align-items: center;
            padding-bottom: 20px;
            border-bottom: 1px solid var(--border-color);
            margin-bottom: 20px;
            flex-wrap: wrap;
            justify-content: center;
            text-align: center;
            position: relative;
            padding-left: 20px;
            padding-right: 20px;
        }

        .profile-picture-wrapper {
            flex-shrink: 0;
            width: 150px;
            height: 150px;
            border-radius: 50%;
            overflow: hidden;
            border: 3px solid var(--primary-color);
            padding: 3px;
            box-shadow: 0 0 0 2px rgba(0,0,0,0.1);
            background-color: #f0f0f0;
            margin-right: 20px;
            margin-left: 0;
            position: relative;
            cursor: pointer;
        }    

        .profile-picture {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center center;
            border-radius: 50%;
            display: block;
        }

        .profile-picture-wrapper input[type="file"] {
            display: none;
        }

        .profile-picture-edit-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.6);
            border-radius: 50%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: #fff;
            font-size: 1.2em;
            opacity: 0;
            transition: opacity 0.3s ease;
            pointer-events: none;
        }

        .profile-picture-edit-overlay i {
            font-size: 1.8em;
            margin-bottom: 5px;
        }

        .profile-picture-wrapper.edit-mode .profile-picture-edit-overlay {
            opacity: 1;
            pointer-events: auto;
        }

        .profile-info {
            flex-grow: 1;
            color: var(--secondary-color);
            margin-top: 15px;
            text-align: center;
            margin-right: 0;
            padding: 0 10px;
        }
        
        @media (min-width: 769px) {
            .profile-header {
                justify-content: flex-start;
                align-items: flex-start;
                text-align: left;
            }
            .profile-picture-wrapper {
                margin-left: 50px;
                margin-right: 40px;
            }
            .profile-info {
                text-align: left;
                margin-top: 0;
                margin-right: 0;
                padding: 0;
            }
            .profile-info h1,
            .profile-info .username,
            .profile-info .sport-details,
            .profile-info .bio {
                text-align: left;
            }
            .contact-links {
                justify-content: flex-start;
            }
            .profile-header-top-actions {
                position: absolute;
                top: 20px;
                right: 20px;
            }
        }

        .profile-actions {
            margin-top: 20px;
            display: none;
            justify-content: center;
            gap: 15px;
            width: 100%;
        }

        .profile-actions button,
        .edit-profile-btn {
            background-color: black;
            color: white;
            border: 2px solid var(--primary-color);
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease, border-color 0.3s ease, color 0.3s ease;
            font-weight: 500;
            white-space: nowrap;
            font-size: 0.95em;
        }

        .profile-actions button:hover,
        .edit-profile-btn:hover {
            background-color: var(--primary-color);
            color: black;
            border-color: black;
        }

        .profile-header-top-actions {
            position: absolute;
            top: 20px;
            right: 20px;
        }
        
        .profile-info .editable-field-group {
            margin-bottom: 10px;
            width: 100%;
        }
        .profile-info .editable-field-group:last-of-type {
            margin-bottom: 0;
        }

        .profile-info .view-mode-text {
            display: block;
            color: var(--secondary-color);
            font-weight: 400;
        }
        .profile-info h1.view-mode-text {
            font-size: 2.2em;
            font-weight: 300;
        }
        .profile-info .username .view-mode-text {
            font-size: 1.2em;
            color: var(--text-light);
            font-weight: 500;
        }
        .profile-info .username .view-mode-text:before {
            content: '@';
        }
        .profile-info .sport-details .view-mode-text {
            font-size: 1.1em;
        }
        .profile-info .bio .view-mode-text {
            font-size: 1em;
            line-height: 1.5;
            margin-top: 15px;
        }

        .profile-info .edit-mode-input {
            display: none;
        }
        .profile-info .edit-mode-input input[type="text"],
        .profile-info .edit-mode-input textarea {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid var(--input-border);
            border-radius: 6px;
            font-size: 1em;
            color: var(--input-text-color);
            background-color: var(--input-bg);
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        }

        .profile-info .edit-mode-input input[type="text"]:focus,
        .profile-info .edit-mode-input textarea:focus {
            outline: none;
            border-color: var(--input-focus-border);
            box-shadow: 0 0 0 3px rgba(255, 251, 0, 0.3);
        }

        .profile-info .edit-mode-input input::placeholder,
        .profile-info .edit-mode-input textarea::placeholder {
            color: var(--input-placeholder);
            opacity: 1;
        }

        .profile-info .edit-mode-input textarea {
            resize: vertical;
            min-height: 80px;
        }

        .profile-info #editAthleteName {
            font-size: 1.8em;
            font-weight: 300;
        }

        .profile-container.edit-mode .profile-info .view-mode-text {
            display: none;
        }

        .profile-container.edit-mode .profile-info .edit-mode-input {
            display: block;
        }

        .contact-links {
            margin-top: 15px;
            display: flex;
            justify-content: flex-start;
            gap: 15px;
        }

        .contact-links a {
            color: var(--secondary-color);
            font-size: 1.8em;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .contact-links a:hover {
            color: var(--primary-color);
        }

        .edit-mode .contact-links a {
            cursor: pointer;
            pointer-events: auto;
        }

        .edit-mode .contact-links a:hover {
            color: var(--primary-color);
        }

        /* --- Publicações (Posts) --- */
        .posts-section {
            margin-top: 30px;
            padding: 0 20px;
        }

        .posts-section h2 {
            text-align: center;
            margin-bottom: 20px;
            font-size: 1.5em;
            color: var(--secondary-color);
            position: relative;
            padding-bottom: 10px;
        }

        .posts-section h2::after {
            content: '';
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            bottom: 0;
            width: 60px;
            height: 2px;
            background-color: var(--primary-color);
        }

        .posts-grid {
            display: grid; /* Alterado de flex para grid */
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); /* Cria colunas responsivas */
            gap: 25px; /* Espaçamento entre os itens do grid */
            padding: 0;
            max-width: 1000px; /* Definindo uma largura máxima para o grid de posts */
            margin: 0 auto; /* Centraliza o grid */
            justify-items: center; /* Centraliza os itens dentro de suas células de grid */
        }

        .post-full-card {
            border: 1px solid var(--border-color);
            border-radius: 8px;
            overflow: hidden;
            background-color: white;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            position: relative;
            width: 100%;
            /* Removido max-width aqui para permitir que o grid controle as larguras */
        }
        .post-full-card[data-post-id] {
            /* Removido cursor: pointer; para não ter clique no card, só nos botões */
        }

        .post-full-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .post-item {
            position: relative;
            width: 100%;
            height: 350px;
            overflow: hidden;
            background-color: #eee;
        }
        .post-item video {
            height: auto;
            max-height: 100%;
        }


        .post-item img,
        .post-item video {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center center;
            display: block;
            transition: transform 0.3s ease;
        }

        .post-item:hover img,
        .post-item:hover video {
            transform: scale(1.05);
        }
        
        .post-caption {
            padding: 10px 15px;
            font-size: 0.95em;
            color: var(--secondary-color);
            line-height: 1.4;
            border-top: 1px solid var(--border-color);
            background-color: #fff;
        }

        .post-actions {
            display: flex;
            padding: 10px 15px;
            gap: 20px;
            border-top: 1px solid var(--border-color);
            background-color: #fff;
        }

        .post-actions button {
            background: none;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 1em;
            color: var(--text-light);
            transition: color 0.2s ease;
            padding: 5px 0;
        }

        .post-actions button:hover {
            color: var(--secondary-color);
        }

        .post-actions .like-button .fas.fa-heart {
            color: var(--text-light);
            transition: color 0.2s ease;
        }

        .post-actions .like-button .fas.fa-heart.liked {
            color: var(--like-color);
        }

        /* Menu de opções do post */
        .post-options-btn {
            position: absolute;
            top: 10px;
            right: 10px;
            background: rgba(0, 0, 0, 0.5);
            color: white;
            border: none;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 1.2em;
            cursor: pointer;
            z-index: 10;
            opacity: 0;
            transition: opacity 0.2s ease, background-color 0.2s ease;
        }

        .post-full-card:hover .post-options-btn {
            opacity: 1;
        }
        .post-options-btn:hover {
            background: rgba(0, 0, 0, 0.7);
        }

        .post-options-menu {
            position: absolute;
            top: 45px;
            right: 10px;
            background-color: white;
            border: 1px solid var(--border-color);
            border-radius: 5px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            z-index: 11;
            display: none;
            flex-direction: column;
            min-width: 120px;
            overflow: hidden;
        }

        .post-options-menu button {
            background: none;
            border: none;
            padding: 10px 15px;
            text-align: left;
            width: 100%;
            cursor: pointer;
            font-size: 0.9em;
            color: var(--secondary-color);
            transition: background-color 0.2s ease, color 0.2s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .post-options-menu button:hover {
            background-color: var(--background-light);
            color: var(--primary-color);
        }
        .post-options-menu button.delete-option:hover {
            color: white;
            background-color: var(--danger-color);
        }


        /* --- Card para Adicionar Nova Postagem --- */
        .add-post-card {
            background-color: var(--add-post-bg);
            border: 2px dashed var(--border-color);
            /* REAJUSTADO: Oculto por padrão, visível em modo de edição */
            display: none;    
            justify-content: center;
            align-items: center;
            color: var(--text-light);
            font-size: 2em;
            cursor: pointer;
            transition: background-color 0.2s ease, border-color 0.2s ease;
            position: relative;
            width: 120px;
            height: 120px;
            /* Removido justify-self e align-self pois o pai agora é flex column */
            margin-top: 20px;
            margin-bottom: 20px;
            flex-shrink: 0;
        }

        .add-post-card:hover {
            background-color: #e0e0e0;
            border-color: var(--primary-color);
        }

        .add-post-card .plus-icon {
        }
        /* REINTRODUZIDO: Mostrar apenas quando o profile-container tem edit-mode */
        .profile-container.edit-mode .add-post-card {
            display: flex;
        }

        /* --- Modal (Geral) --- */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0,0,0,0.7);
            justify-content: center;
            align-items: center;
            backdrop-filter: blur(5px);
        }

        .modal-content {
            background-color: #fefefe;
            margin: auto;
            padding: 30px;
            border-radius: 8px;
            width: 90%;
            max-width: 500px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
            position: relative;
            animation: fadeIn 0.3s ease-out;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0;
            padding-bottom: 10px;
            border-bottom: 1px solid var(--border-color);
        }

        .modal-header h3 {
            margin: 0;
            color: var(--secondary-color);
        }

        .close-button {
            color: #aaa;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
            transition: color 0.3s ease;
        }

        .close-button:hover,
        .close-button:focus {
            color: #333;
            text-decoration: none;
        }

        .modal-body {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .modal-body input[type="file"] {
            display: none;
        }

        .custom-file-upload {
            display: inline-block;
            background-color: black;
            color: white;
            border: 2px solid var(--primary-color);
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 500;
            transition: background-color 0.3s ease, border-color 0.3s ease, color 0.3s ease;
            text-align: center;
            margin-bottom: 0;
            width: fit-content;
        }

        .custom-file-upload:hover {
            background-color: var(--primary-color);
            color: black;
            border-color: black;
        }

        .modal-body input[type="text"],
        .modal-body textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid var(--border-color);
            border-radius: 4px;
            font-size: 1em;
            font-family: 'Roboto', sans-serif;
            color: var(--input-text-color);
            background-color: var(--input-bg);
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }
        .modal-body textarea {
            resize: vertical;
            min-height: 60px;
        }

        .modal-body input[type="text"]:focus,
        .modal-body textarea:focus {
            outline: none;
            border-color: var(--input-focus-border);
            box-shadow: 0 0 0 3px rgba(255, 251, 0, 0.3);
        }

        .modal-preview {
            max-width: 100%;
            max-height: 200px;
            object-fit: contain;
            border-radius: 4px;
            margin-top: 10px;
            display: none;
            align-self: center;
        }

        .modal-footer {
            margin-top: 0;
            text-align: right;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .modal-footer button {
            padding: 10px 20px;
            border-radius: 5px;
            font-size: 1em;
            cursor: pointer;
            transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease;
            font-weight: 500;
        }

        .modal-footer .add-btn {
            background-color: black;
            color: white;
            border: 2px solid var(--primary-color);
        }

        .modal-footer .add-btn:hover {
            background-color: var(--primary-color);
            color: black;
            border-color: black;
        }

        .modal-footer .cancel-modal-btn {
            background-color: black;
            color: white;
            border: 2px solid var(--border-color);
        }

        .modal-footer .cancel-modal-btn:hover {
            background-color: var(--border-color);
            color: black;
            border-color: black;
        }

        /* NOVO: Modal de Edição de Post */
        .edit-post-modal .modal-content {
            max-width: 550px;
        }

        /* --- NOVO MODAL DE COMENTÁRIOS --- */
        .comment-modal .modal-content {
            max-width: 600px;
        }

        .comment-list {
            list-style: none;
            padding: 0;
            margin-top: 10px;
            max-height: 300px;
            overflow-y: auto;
            border-top: 1px solid #eee;
            padding-top: 10px;
        }

        .comment-item {
            margin-bottom: 10px;
            padding-bottom: 8px;
            border-bottom: 1px dashed #eee;
            font-size: 0.9em;
            color: #444;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }
        .comment-item:last-child {
            border-bottom: none;
        }
        .comment-item strong {
            color: var(--secondary-color);
            margin-right: 5px;
        }
        .comment-text-content {
            flex-grow: 1;
            margin-right: 10px;
        }

        .comment-actions {
            display: flex;
            gap: 5px;
            flex-shrink: 0;
        }
        .comment-actions button {
            background: none;
            border: none;
            cursor: pointer;
            color: var(--text-light);
            font-size: 0.8em;
            padding: 2px;
            transition: color 0.2s ease;
        }
        .comment-actions button:hover {
            color: var(--secondary-color);
        }
        .comment-actions button.delete-comment-btn:hover {
            color: var(--danger-color);
        }

        .comment-edit-input {
            width: 100%;
            padding: 5px 8px;
            border: 1px solid var(--border-color);
            border-radius: 4px;
            font-size: 0.9em;
            display: none;
        }
        .comment-item.editing .comment-edit-input {
            display: block;
        }
        .comment-item.editing .comment-text-content {
            display: none;
        }
        .comment-item.editing .comment-actions {
            display: none;
        }


        .comment-input-area {
            display: flex;
            gap: 10px;
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px solid var(--border-color);
        }
        .comment-input-area input {
            flex-grow: 1;
            border: 1px solid #ccc;
            border-radius: 5px;
            padding: 8px 10px;
            font-size: 0.95em;
        }
        .comment-input-area button {
            background-color: var(--primary-color);
            color: var(--secondary-color);
            border: 1px solid var(--primary-color);
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 500;
            transition: background-color 0.2s ease, color 0.2s ease;
        }
        .comment-input-area button:hover {
            background-color: gold;
            color: black;
        }

        /* --- Rodapé --- */
        .profile-footer {
            text-align: center;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid var(--border-color);
            color: var(--text-light);
            font-size: 0.9em;
            padding-bottom: 20px;
        }

        /* --- Responsividade --- */
        @media (max-width: 768px) {
            .profile-header {
                flex-direction: column;
                text-align: center;
                padding-bottom: 80px;
                padding-left: 0;
                padding-right: 0;
            }

            .profile-picture-wrapper {
                margin-right: 0;
                margin-left: 0;
                margin-bottom: 20px;
            }

            .profile-info {
                margin-top: 0;
                text-align: center;
                margin-right: 0;
                padding: 0;
            }

            .profile-info h1.view-mode-text {
                font-size: 1.8em;
            }

            .profile-info .username .view-mode-text {
                font-size: 1.1em;
            }

            .profile-info .bio .view-mode-text {
                font-size: 0.95em;
            }

            .posts-grid {
                grid-template-columns: 1fr; /* Em telas menores, volta para uma coluna */
                max-width: 100%;
                padding: 0 10px;
            }
            .post-full-card {
                max-width: 100%;
            }

            .add-post-card {
                width: 100px;
                height: 100px;
                font-size: 1.8em;
            }

            .profile-header-top-actions {
                position: static;
                width: 100%;
                margin-top: 20px;
                display: flex;
                justify-content: center;
            }

            .profile-actions {
                flex-direction: row;
                justify-content: center;
                gap: 10px;
            }

            .post-item {
                height: 250px;
            }
        }

        @media (max-width: 480px) {
            .page-header {
                padding: 10px 20px;
                min-height: 70px;
            }

            .page-header h1 {
                font-size: 1.5em;
            }

            .btn-voltar {
                padding: 10px 15px;
                font-size: 0.9em;
            }

            .profile-container {
                padding: 10px;
            }

            .profile-picture-wrapper {
                width: 100px;
                height: 100px;
            }

            .profile-info h1.view-mode-text {
                font-size: 1.5em;
            }

            .profile-info .username .view-mode-text {
                font-size: 1em;
            }

            .contact-links a {
                font-size: 1.5em;
            }
            
            .posts-grid {
                gap: 15px;
            }

            .add-post-card {
                width: 80px;
                height: 80px;
                font-size: 1.5em;
            }

            .modal-content {
                padding: 20px;
            }

            .modal-footer {
                flex-direction: column;
                gap: 8px;
            }

            .modal-footer button {
                width: 100%;
            }

            .comment-list {
                max-height: 200px;
            }
        }
    </style>
</head>    

<body>
    <div class="profile-container" id="profileContainer">
        <header class="page-header">
            <div class="header-left-group">
                <a href="#" class="logo">
                    
                </a>
                <h1>Atletas</h1>
            </div>
            
            <a href="inicio.php">
                <button class="btn-voltar">
                    Voltar
                </button>
            </a>
        </header>

        <header class="profile-header">
            <div class="profile-picture-wrapper" id="profilePictureWrapper">
                <img id="profilePicture" class="profile-picture" src="img/branco.jpegcv " alt="Foto de Perfil">
                <label for="profilePictureInput" class="profile-picture-edit-overlay">
                    <i class="fas fa-camera"></i>
                    <span>Mudar Foto</span>
                </label>
                <input type="file" id="profilePictureInput" accept="image/*">
            </div>
            <div class="profile-info">
                <div class="editable-field-group">
                    <h1 id="athleteName" class="view-mode-text">Carregando Nome...</h1>
                    <span class="edit-mode-input">
                        <input type="text" id="editAthleteName" value="" placeholder="Nome Completo do Atleta">
                    </span>
                </div>

                <div class="editable-field-group">
                    <p class="username"><span id="usernameText" class="view-mode-text">carregando_usuario</span></p>
                    <span class="edit-mode-input">
                        <input type="text" id="editUsername" value="" placeholder="nome_do_atleta">
                    </span>
                </div>
                
                <div class="editable-field-group">
                    <p class="sport-details"><span id="sportText" class="view-mode-text">Carregando Modalidade...</span></p>
                    <span class="edit-mode-input">
                        <input type="text" id="editSport" value="" placeholder="Modalidade Esportiva">
                    </span>
                </div>

                <div class="editable-field-group">
                    <p class="bio"><span id="bioText" class="view-mode-text">Carregando biografia...</span></p>
                    <span class="edit-mode-input">
                        <textarea id="editBio" placeholder="Escreva uma breve descrição sobre o perfil." rows="4"></textarea>
                    </span>
                </div>

                <div class="contact-links">
                    <a href="mailto:exemplo@email.com" aria-label="Enviar e-mail" id="emailLink"><i class="fas fa-envelope"></i></a>
                    <a href="https://wa.me/55DDDXXXXXXXXX" target="_blank" aria-label="Fale no WhatsApp" id="whatsappLink"><i class="fab fa-whatsapp"></i></a>
                    <a href="https://www.instagram.com/" target="_blank" aria-label="Siga no Instagram" id="instagramLink"><i class="fab fa-instagram"></i></a>
                </div>

                <div class="profile-actions" id="profileActions">
                    <button class="save-btn" id="saveProfileBtn">Salvar</button>
                    <button class="cancel-btn" id="cancelEditBtn">Cancelar</button>
                </div>
            </div>

            <div class="profile-header-top-actions">
                <button class="edit-profile-btn" id="editProfileBtn">Editar Perfil</button>
            </div>
        </header>

        <section class="posts-section">
            <h2>Publicações</h2>
            <div class="posts-grid" id="postsGrid">
                <div class="add-post-card" id="addPostCard">
                    <i class="fas fa-plus plus-icon"></i>
                </div>
            </div>
        </section>

       
    </div>

    <div id="addPostModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Adicionar Nova Publicação</h3>
                <span class="close-button" id="closeModalBtn">&times;</span>
            </div>
            <div class="modal-body">
                <label for="postMediaInput" class="custom-file-upload">
                    <i class="fas fa-upload"></i> Escolher Arquivo
                </label>
                <input type="file" id="postMediaInput" accept="image/*,video/*">
                <img id="mediaPreviewImage" class="modal-preview" alt="Prévia da imagem">
                <video id="mediaPreviewVideo" class="modal-preview" controls muted></video>
                <textarea id="postDescriptionInput" placeholder="Escreva uma legenda para sua publicação..." rows="4"></textarea>
            </div>
            <div class="modal-footer">
                <button class="add-btn" id="createPostBtn">Publicar</button>
                <button class="cancel-modal-btn" id="cancelPostBtn">Cancelar</button>
            </div>
        </div>
    </div>

    <div id="editContactModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Editar Informações de Contato</h3>
                <span class="close-button" id="closeContactModalBtn">&times;</span>
            </div>
            <div class="modal-body">
                <label for="editEmailInput">Email:</label>
                <input type="text" id="editEmailInput" placeholder="Seu email de contato">

                <label for="editWhatsappInput">WhatsApp (Numero):</label>
                <input type="text" id="editWhatsappInput" placeholder="Ex: 5511987654321">

                <label for="editInstagramInput">Instagram (link do perfil ou Usuário):</label>
                <input type="text" id="editInstagramInput" placeholder="Ex: seunome.atleta">
            </div>
            <div class="modal-footer">
                <button class="add-btn" id="saveContactBtn">Salvar Contato</button>
                <button class="cancel-modal-btn" id="cancelContactBtn">Cancelar</button>
            </div>
        </div>
    </div>

    <div id="editPostModal" class="modal edit-post-modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Editar Publicação</h3>
                <span class="close-button" id="closeEditPostModalBtn">&times;</span>
            </div>
            <div class="modal-body">
                <label for="editPostMediaInput" class="custom-file-upload">
                    <i class="fas fa-upload"></i> Mudar Arquivo
                </label>
                <input type="file" id="editPostMediaInput" accept="image/*,video/*">
                <img id="editMediaPreviewImage" class="modal-preview" alt="Prévia da imagem">
                <video id="editMediaPreviewVideo" class="modal-preview" controls muted></video>
                <textarea id="editPostDescriptionInput" placeholder="Edite a legenda da sua publicação..." rows="4"></textarea>
            </div>
            <div class="modal-footer">
                <button class="add-btn" id="saveEditedPostBtn">Salvar Edição</button>
                <button class="cancel-modal-btn" id="cancelEditPostBtn">Cancelar</button>
            </div>
        </div>
    </div>

    <div id="commentModal" class="modal comment-modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Comentários</h3>
                <span class="close-button" id="closeCommentModalBtn">&times;</span>
            </div>
            <div class="modal-body">
                <ul id="commentList" class="comment-list">
                    </ul>
                <div class="comment-input-area">
                    <input type="text" id="newCommentInput" placeholder="Adicionar um comentário...">
                    <button id="sendCommentBtn">Enviar</button>
                </div>
            </div>
        </div>
    </div>

    <script>
    // Variável PHP para JavaScript
    const currentUserId = <?php echo json_encode($user_id); ?>;

    // Elementos do DOM
    const profilePicture = document.getElementById('profilePicture');
    const profilePictureInput = document.getElementById('profilePictureInput');
    const profileContainer = document.getElementById('profileContainer');
    const editProfileBtn = document.getElementById('editProfileBtn');
    const saveProfileBtn = document.getElementById('saveProfileBtn');
    const cancelEditBtn = document.getElementById('cancelEditBtn');
    const profileActions = document.getElementById('profileActions');
    const profilePictureWrapper = document.getElementById('profilePictureWrapper');

    const emailLink = document.getElementById('emailLink');
    const whatsappLink = document.getElementById('whatsappLink');
    const instagramLink = document.getElementById('instagramLink');

    const editContactModal = document.getElementById('editContactModal');
    const editEmailInput = document.getElementById('editEmailInput');
    const editWhatsappInput = document.getElementById('editWhatsappInput');
    const editInstagramInput = document.getElementById('editInstagramInput');
    const closeContactModalBtn = document.getElementById('closeContactModalBtn');
    const cancelContactBtn = document.getElementById('cancelContactBtn');
    const saveContactBtn = document.getElementById('saveContactBtn');

    const addPostCard = document.getElementById('addPostCard');
    const addPostModal = document.getElementById('addPostModal');
    const closeModalBtn = document.getElementById('closeModalBtn');
    const cancelPostBtn = document.getElementById('cancelPostBtn');
    const postMediaInput = document.getElementById('postMediaInput');
    const mediaPreviewImage = document.getElementById('mediaPreviewImage');
    const mediaPreviewVideo = document.getElementById('mediaPreviewVideo');
    const postDescriptionInput = document.getElementById('postDescriptionInput');
    const createPostBtn = document.getElementById('createPostBtn');

    const commentModal = document.getElementById('commentModal');
    const closeCommentModalBtn = document.getElementById('closeCommentModalBtn');
    const commentList = document.getElementById('commentList');
    const newCommentInput = document.getElementById('newCommentInput');
    const sendCommentBtn = document.getElementById('sendCommentBtn');
    let currentOpenPostId = null;

    const editPostModal = document.getElementById('editPostModal');
    const closeEditPostModalBtn = document.getElementById('closeEditPostModalBtn');
    const editPostMediaInput = document.getElementById('editPostMediaInput');
    const editMediaPreviewImage = document.getElementById('editMediaPreviewImage');
    const editMediaPreviewVideo = document.getElementById('editMediaPreviewVideo');
    const editPostDescriptionInput = document.getElementById('editPostDescriptionInput');
    const saveEditedPostBtn = document.getElementById('saveEditedPostBtn');
    const cancelEditPostBtn = document.getElementById('cancelEditPostBtn');
    let currentEditingPostElement = null;


    const editableFields = {
        athleteName: { view: document.getElementById('athleteName'), edit: document.getElementById('editAthleteName') },
        username:    { view: document.getElementById('usernameText'), edit: document.getElementById('editUsername') },
        bio:         { view: document.getElementById('bioText'), edit: document.getElementById('editBio') },
        sport:       { view: document.getElementById('sportText'), edit: document.getElementById('editSport') },
        emailLink:   { view: emailLink },
        whatsappLink:{ view: whatsappLink },
        instagramLink:{ view: instagramLink }
    };

    let originalValues = {};
    let originalProfilePicSrc = '';

    // Função para carregar perfil do atleta
    async function loadProfile() {
        // Usa currentUserId se for válido. Se for 'null' (string), usa 1 para demonstração.
        const userIdToFetch = (!currentUserId || currentUserId === 'null') ? 1 : currentUserId;

        try {
            // ALTEADO: fetch para o script de perfil, que deve pegar as informações do perfil
            const resp = await fetch(`api/get_profile.php?user_id=${userIdToFetch}`); // Supondo que você tem um get_profile.php
            const data = await resp.json();

            if (!resp.ok || !data.success) {
                console.warn('Perfil não encontrado no backend ou erro na API. Exibindo dados padrão.');
                editableFields.athleteName.view.textContent = 'Nome do Atleta Padrão';
                editableFields.username.view.textContent    = 'usuario_padrao';
                editableFields.bio.view.textContent         = 'Bio padrão do atleta.';
                editableFields.sport.view.textContent       = 'Esporte Padrão';
               
                return;
            }

            const profile = data.profile;

            // ATENÇÃO: As colunas aqui (nome_completo, username, bio, modalidade, etc.)
            // devem CORRESPONDER aos nomes das colunas da SUA TABELA DE PERFIS DE ATLETAS.
            // Se sua tabela de usuários só tem 'usuario' e não 'nome_completo', ajuste aqui.
            editableFields.athleteName.view.textContent = profile.nome_completo || profile.usuario || 'Nome do Atleta'; // Adicionado profile.usuario
            editableFields.username.view.textContent    = profile.username || profile.usuario || 'usuario';             // Adicionado profile.usuario
            editableFields.bio.view.textContent         = profile.bio || '';
            editableFields.sport.view.textContent       = profile.modalidade || '';

            if (profile.foto_perfil_url) {
                profilePicture.src = profile.foto_perfil_url;
            } else {
               
            }
            originalProfilePicSrc = profilePicture.src;

            editableFields.athleteName.edit.value = profile.nome_completo || profile.usuario || ''; // Adicionado profile.usuario
            editableFields.username.edit.value    = profile.username || profile.usuario || '';       // Adicionado profile.usuario
            editableFields.bio.edit.value         = profile.bio || '';
            editableFields.sport.edit.value       = profile.modalidade || '';

            emailLink.href = profile.email_contato ? `mailto:${profile.email_contato}` : '#';

            const whatsappNum = profile.whatsapp && !profile.whatsapp.startsWith('55') ? `55${profile.whatsapp}` : profile.whatsapp;
            whatsappLink.href = whatsappNum ? `https://wa.me/${whatsappNum}` : '#';

            const instagramHandle = profile.instagram ? profile.instagram.replace(/^@/, '') : '';
            instagramLink.href = instagramHandle ? `https://www.instagram.com/${instagramHandle}/` : '#';

            for (const key in editableFields) {
                if (editableFields[key].edit) {
                    originalValues[key] = editableFields[key].edit.value;
                }
            }
            originalValues.emailLink = emailLink.href;
            originalValues.whatsappLink = whatsappLink.href;
            originalValues.instagramLink = instagramLink.href;

            editEmailInput.value = profile.email_contato || '';
            editWhatsappInput.value = profile.whatsapp || '';
            editInstagramInput.value = instagramHandle;

        } catch (err) {
            console.error('Erro na requisição Fetch (loadProfile):', err);
            alert('Não foi possível carregar o perfil: ' + err.message);    
        }
    }

    // Função para alternar o modo de edição do perfil
    function toggleEditMode(enable) {
        if (enable) {
            profileContainer.classList.add('edit-mode');
            profilePictureWrapper.classList.add('edit-mode');
            editProfileBtn.style.display = 'none';
            profileActions.style.display = 'flex';

            for (const key in editableFields) {
                if (editableFields[key].edit) {
                    originalValues[key] = editableFields[key].edit.value;
                }
            }
            originalProfilePicSrc = profilePicture.src;
            originalValues.emailLink = emailLink.href;
            originalValues.whatsappLink = whatsappLink.href;
            originalValues.instagramLink = instagramLink.href;

        } else {
            profileContainer.classList.remove('edit-mode');
            profilePictureWrapper.classList.remove('edit-mode');
            editProfileBtn.style.display = 'block';
            profileActions.style.display = 'none';
        }
    }

    // Event listeners para edição de perfil (texto e foto de perfil)
    editProfileBtn.addEventListener('click', () => toggleEditMode(true));

    saveProfileBtn.addEventListener('click', async () => {
        const formData = new FormData();

        // ATENÇÃO: Os campos aqui (nome_completo, username, bio, modalidade)
        // devem CORRESPONDER aos nomes esperados pelo seu 'update_profile.php'
        // e às suas colunas no banco de dados.
        // Se sua coluna é 'usuario', use 'usuario' aqui.
        formData.append('nome_completo', editableFields.athleteName.edit.value); // Ou 'usuario'
        formData.append('username', editableFields.username.edit.value);         // Ou 'usuario'
        formData.append('bio', editableFields.bio.edit.value);
        formData.append('modalidade', editableFields.sport.edit.value);
        formData.append('user_id', currentUserId);

        if (profilePictureInput.files.length > 0) {
            formData.append('foto_perfil', profilePictureInput.files[0]);
        } else if (profilePicture.src.includes('')) {
            // Se a foto atual é a padrão, e o usuário não selecionou uma nova,
            // pode enviar uma instrução para o backend remover a foto existente.
            // Ex: formData.append('remove_photo', 'true');
        }


        try {
            const resp = await fetch('api/update_profile.php', {
                method: 'POST',
                body: formData
            });

            const data = await resp.json();

            if (!resp.ok || !data.success) {
                throw new Error(data.message || 'Falha ao salvar perfil');
            }

            alert('Perfil atualizado com sucesso!');

            // Atualiza a foto de perfil no frontend com a URL retornada do backend
            if (data.foto_perfil_url) {
                profilePicture.src = data.foto_perfil_url;
                originalProfilePicSrc = data.foto_perfil_url;
            } else { // Se o backend retornou null (foto removida)
               
            }

            // ATENÇÃO: Ajustar conforme os nomes das suas colunas reais ('usuario' ou 'nome_completo')
            editableFields.athleteName.view.textContent = editableFields.athleteName.edit.value;
            editableFields.username.view.textContent = editableFields.username.edit.value;
            editableFields.bio.view.textContent = editableFields.bio.edit.value;
            editableFields.sport.view.textContent = editableFields.sport.edit.value;

            toggleEditMode(false);

        } catch (err) {
            console.error('Erro ao salvar perfil:', err);
            alert('Erro ao salvar perfil: ' + err.message);
        }
    });

    cancelEditBtn.addEventListener('click', () => {
        for (const key in editableFields) {
            if (editableFields[key].edit) {
                editableFields[key].edit.value = originalValues[key];
            }
        }
        profilePicture.src = originalProfilePicSrc;

        emailLink.href = originalValues.emailLink;
        whatsappLink.href = originalValues.whatsappLink;
        instagramLink.href = originalValues.instagramLink;

        toggleEditMode(false);
    });

    profilePictureInput.addEventListener('change', e => {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = ev => profilePicture.src = ev.target.result;
            reader.readAsDataURL(file);
        } else {
            profilePicture.src = originalProfilePicSrc;
        }
    });

    // Funções e event listeners para o modal de edição de contato
    function openContactModal(event) {
        if (profileContainer.classList.contains('edit-mode')) {
            event.preventDefault();
            editContactModal.style.display = 'flex';

            editEmailInput.value = emailLink.href.includes('mailto:') ? emailLink.href.replace('mailto:', '') : '';

            const whatsappMatch = whatsappLink.href.match(/\d+/g);
            editWhatsappInput.value = whatsappMatch ? whatsappMatch.join('') : '';

            const instaMatch = instagramLink.href.match(/\/([a-zA-Z0-9._]+)\/?$/);
            editInstagramInput.value = instaMatch ? instaMatch[1].replace(/^@/, '') : '';
        }
    }

    emailLink.addEventListener('click', openContactModal);
    whatsappLink.addEventListener('click', openContactModal);
    instagramLink.addEventListener('click', openContactModal);

    closeContactModalBtn.addEventListener('click', () => {
        editContactModal.style.display = 'none';
    });

    cancelContactBtn.addEventListener('click', () => {
        editContactModal.style.display = 'none';
    });

    // Event listener global para fechar modais ao clicar fora ou esconder menus
    window.addEventListener('click', e => {
        if (e.target == editContactModal) {
            editContactModal.style.display = 'none';
        }
        if (e.target == commentModal) {
            commentModal.style.display = 'none';
        }
        if (e.target == editPostModal) {
            editPostModal.style.display = 'none';
            currentEditingPostElement = null;
        }
        // Oculta todos os menus de opções abertos ao clicar fora
        document.querySelectorAll('.post-options-menu').forEach(menu => {
            // Certifica-se de que o clique não foi dentro do próprio menu ou no botão que o abriu
            if (menu.style.display === 'flex' && !menu.contains(e.target) && !e.target.closest('.post-options-btn')) {
                menu.style.display = 'none';
            }
        });
    });

    saveContactBtn.addEventListener('click', async () => {
        const updatedContactData = {
            email_contato: editEmailInput.value.trim(),
            whatsapp: editWhatsappInput.value.trim(),
            instagram: editInstagramInput.value.trim().startsWith('@') ? editInstagramInput.value.trim().substring(1) : editInstagramInput.value.trim(),
            user_id: currentUserId
        };

        for (const key in updatedContactData) {
            if (!updatedContactData[key]) {
                updatedContactData[key] = null;
            }
        }

        try {
            const resp = await fetch('api/update_profile.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(updatedContactData)
            });
            const data = await resp.json();

            if (!resp.ok || !data.success) {
                throw new Error(data.message || 'Falha ao atualizar contato');
            }

            alert('Informações de contato atualizadas com sucesso!');

            emailLink.href = updatedContactData.email_contato ? `mailto:${updatedContactData.email_contato}` : '#';

            const whatsappNum = updatedContactData.whatsapp && !updatedContactData.whatsapp.startsWith('55')
                ? `55${updatedContactData.whatsapp}`
                : updatedContactData.whatsapp;
            whatsappLink.href = whatsappNum ? `https://wa.me/${whatsappNum}` : '#';

            const instagramHandle = updatedContactData.instagram ? updatedContactData.instagram.replace(/^@/, '') : '';
            instagramLink.href = instagramHandle ? `https://www.instagram.com/${instagramHandle}/` : '#';

            editContactModal.style.display = 'none';

            loadProfile();    
        } catch (err) {
            console.error('Erro na requisição Fetch (salvar contato):', err);
            alert('Erro ao salvar informações de contato: ' + err.message);
        }
    });

    // --- LÓGICA PARA O MODAL DE ADICIONAR NOVA PUBLICAÇÃO ---

    addPostCard.addEventListener('click', () => {
        addPostModal.style.display = 'flex';
        postMediaInput.value = '';
        mediaPreviewImage.src = '';
        mediaPreviewImage.style.display = 'none';
        mediaPreviewVideo.src = '';
        mediaPreviewVideo.style.display = 'none';
        postDescriptionInput.value = '';
    });

    closeModalBtn.addEventListener('click', () => {
        addPostModal.style.display = 'none';
    });

    cancelPostBtn.addEventListener('click', () => {
        addPostModal.style.display = 'none';
    });

    postMediaInput.addEventListener('change', (e) => {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = (event) => {
                if (file.type.startsWith('image/')) {
                    mediaPreviewImage.src = event.target.result;
                    mediaPreviewImage.style.display = 'block';
                    mediaPreviewVideo.style.display = 'none';
                } else if (file.type.startsWith('video/')) {
                    mediaPreviewVideo.src = event.target.result;
                    mediaPreviewVideo.style.display = 'block';
                    mediaPreviewImage.style.display = 'none';
                }
            };
            reader.readAsDataURL(file);
        } else {
            mediaPreviewImage.style.display = 'none';
            mediaPreviewVideo.style.display = 'none';
        }
    });

    createPostBtn.addEventListener('click', async () => {
        const file = postMediaInput.files[0];
        const description = postDescriptionInput.value.trim();

        if (!file && !description) {
            alert('Por favor, selecione uma imagem/vídeo ou escreva uma legenda para sua publicação.');
            return;
        }

        const formData = new FormData();
        if (file) {
            formData.append('media_file', file);
        }
        formData.append('description', description);
        formData.append('user_id', currentUserId);

        try {
            const response = await fetch('api/create_post.php', {
                method: 'POST',
                body: formData
            });
            const result = await response.json();

            if (response.ok && result.success) {
                alert('Publicação criada com sucesso!');
                addPostModal.style.display = 'none';
                loadPosts(); // Recarrega os posts após criar um novo
            } else {
                throw new Error(result.message || 'Erro desconhecido ao criar publicação.');
            }
        }
            catch (error) {
            console.error('Erro ao publicar:', error);
            alert('Não foi possível publicar: ' + error.message);
        }
    });

    // --- FUNÇÃO PARA ADICIONAR UM POST AO GRID (RENDERIZAÇÃO) ---
    function addPostToGrid(postData) {
        const postsGrid = document.getElementById('postsGrid');
        const addPostCardElement = document.getElementById('addPostCard');

        const postFullCard = document.createElement('div');
        postFullCard.classList.add('post-full-card');
        postFullCard.dataset.postId = postData.id;

        const postItem = document.createElement('div');
        postItem.classList.add('post-item');

        let mediaElement;
        if (postData.mediaType === 'image') {
            mediaElement = document.createElement('img');
            mediaElement.src = postData.mediaUrl;
            mediaElement.alt = postData.description || 'Publicação de imagem';
        } else if (postData.mediaType === 'video') {
            mediaElement = document.createElement('video');
            mediaElement.src = postData.mediaUrl;
            mediaElement.controls = true;
            mediaElement.muted = true;
            mediaElement.autoplay = false;
        }
        if (mediaElement) {
            postItem.appendChild(mediaElement);
        }
        
        postFullCard.appendChild(postItem);

        if (postData.description) {
            const postCaption = document.createElement('p');
            postCaption.classList.add('post-caption');
            postCaption.textContent = postData.description;
            postFullCard.appendChild(postCaption);
        }

        const postActions = document.createElement('div');
        postActions.classList.add('post-actions');

        const likeButton = document.createElement('button');
        likeButton.classList.add('like-button');
        const likeIcon = document.createElement('i');
        likeIcon.classList.add('fas', 'fa-heart');
        if (postData.isLiked) {
            likeIcon.classList.add('liked');
        }
        const likeCount = document.createElement('span');
        likeCount.classList.add('like-count');
        likeCount.textContent = postData.likes || 0;
        likeButton.appendChild(likeIcon);
        likeButton.appendChild(document.createTextNode(' '));
        likeButton.appendChild(likeCount);
        postActions.appendChild(likeButton);

        likeButton.addEventListener('click', async (event) => {
            event.stopPropagation();
            const currentLikes = parseInt(likeCount.textContent);
            const isLiked = likeIcon.classList.contains('liked');
            
            try {
                const response = await fetch('api/toggle_like.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ post_id: postData.id })
                });
                const result = await response.json();

                if (result.success) {
                    if (result.action === 'liked') {
                        likeCount.textContent = currentLikes + 1;
                        likeIcon.classList.add('liked');
                    } else {
                        likeCount.textContent = currentLikes - 1;
                        likeIcon.classList.remove('liked');
                    }
                } else {
                    throw new Error(result.message || 'Erro ao curtir/descurtir.');
                }
            } catch (error) {
                console.error('Erro na ação de curtir:', error);
                alert('Não foi possível realizar a ação de curtir.');
            }
        });

        const commentButton = document.createElement('button');
        commentButton.classList.add('comment-button');
        const commentIcon = document.createElement('i');
        commentIcon.classList.add('fas', 'fa-comment-dots');
        const commentCount = document.createElement('span');
        commentCount.classList.add('comment-count');
        commentCount.textContent = postData.commentsCount || 0;
        commentButton.appendChild(commentIcon);
        commentButton.appendChild(document.createTextNode(' '));
        commentButton.appendChild(commentCount);
        postActions.appendChild(commentButton);

        commentButton.addEventListener('click', (event) => {
            event.stopPropagation();
            openCommentModal(postData.id, postData.comments);
        });

        postFullCard.appendChild(postActions);

        const postOptionsBtn = document.createElement('button');
        postOptionsBtn.classList.add('post-options-btn');
        postOptionsBtn.innerHTML = '<i class="fas fa-ellipsis-v"></i>';
        postFullCard.appendChild(postOptionsBtn);

        const postOptionsMenu = document.createElement('div');
        postOptionsMenu.classList.add('post-options-menu');

        const editPostOption = document.createElement('button');
        editPostOption.innerHTML = '<i class="fas fa-edit"></i> Editar';
        editPostOption.addEventListener('click', (event) => {
            event.stopPropagation();
            postOptionsMenu.style.display = 'none';
            openEditPostModal(postFullCard, postData);
        });
        postOptionsMenu.appendChild(editPostOption);

        const deletePostOption = document.createElement('button');
        deletePostOption.classList.add('delete-option');
        deletePostOption.innerHTML = '<i class="fas fa-trash-alt"></i> Excluir';
        deletePostOption.addEventListener('click', async (event) => {
            event.stopPropagation();
            postOptionsMenu.style.display = 'none';
            if (confirm('Tem certeza que deseja excluir esta publicação? Esta ação é irreversível.')) {
                await deletePost(postFullCard);
            }
        });
        postOptionsMenu.appendChild(deletePostOption);

        postFullCard.appendChild(postOptionsMenu);

        postOptionsBtn.addEventListener('click', (event) => {
            event.stopPropagation();
            document.querySelectorAll('.post-options-menu').forEach(menu => {
                if (menu !== postOptionsMenu) {
                    menu.style.display = 'none';
                }
            });
            postOptionsMenu.style.display = postOptionsMenu.style.display === 'flex' ? 'none' : 'flex';
        });

        // Insere o post completo no grid, logo após o addPostCard
        // A lógica de ordenação e inserção é crucial aqui
        const addCard = document.getElementById('addPostCard');
        if (addCard && addCard.parentNode === postsGrid) {
            // Encontra o primeiro post real para inserir o novo post antes dele (para ordem cronológica inversa)
            // Se não houver posts ainda (além do addCard), insere o novo post após o addCard
            const firstPost = postsGrid.querySelector('.post-full-card');
            if (firstPost) {
                postsGrid.insertBefore(postFullCard, firstPost);
            } else {
                postsGrid.appendChild(postFullCard); // Adiciona após o addCard se ele for o único
            }
        } else {
            postsGrid.appendChild(postFullCard); // Fallback caso addCard não seja encontrado ou esteja fora do grid
        }
    }

    // --- LÓGICA PARA CARREGAR POSTS DO BACKEND ---
    async function loadPosts() {
        const postsGrid = document.getElementById('postsGrid');
        const addPostCardElement = document.getElementById('addPostCard');
        
        // Remove todos os posts existentes, mas mantém o addPostCard se ele já estiver no DOM
        Array.from(postsGrid.children).forEach(child => {
            if (child !== addPostCardElement) {
                child.remove();
            }
        });
        
        // Garante que o addPostCard esteja no grid
        if (!addPostCardElement.parentNode) {
                postsGrid.appendChild(addPostCardElement);
        }
        // Move o addPostCard para o início do grid (ele será o primeiro elemento)
        postsGrid.insertBefore(addPostCardElement, postsGrid.firstChild);


        const userIdToFetch = (!currentUserId || currentUserId === 'null') ? 1 : currentUserId;

        try {
            // ALTEADO: Chamando o NOVO script dedicado para posts por usuário
            const response = await fetch(`api/get_posts_by_user.php?user_id=${userIdToFetch}`);
            const data = await response.json();

            if (data.success) {
                // Os posts são retornados do mais recente para o mais antigo pelo PHP.
                data.posts.forEach(post => {
                    // Criamos um novo elemento para ser o post
                    const newPostFullCard = document.createElement('div');
                    newPostFullCard.classList.add('post-full-card');
                    newPostFullCard.dataset.postId = post.id;

                    const postItem = document.createElement('div');
                    postItem.classList.add('post-item');
                    let mediaElement;
                    if (post.mediaType === 'image') {
                        mediaElement = document.createElement('img');
                        mediaElement.src = post.mediaUrl;
                        mediaElement.alt = post.description || 'Publicação de imagem';
                    } else if (post.mediaType === 'video') {
                        mediaElement = document.createElement('video');
                        mediaElement.src = post.mediaUrl;
                        mediaElement.controls = true;
                        mediaElement.muted = true;
                        mediaElement.autoplay = false;
                    }
                    if (mediaElement) {
                        postItem.appendChild(mediaElement);
                    }
                    newPostFullCard.appendChild(postItem);

                    if (post.description) {
                        const postCaption = document.createElement('p');
                        postCaption.classList.add('post-caption');
                        postCaption.textContent = post.description;
                        newPostFullCard.appendChild(postCaption);
                    }

                    const postActions = document.createElement('div');
                    postActions.classList.add('post-actions');

                    const likeButton = document.createElement('button');
                    likeButton.classList.add('like-button');
                    const likeIcon = document.createElement('i');
                    likeIcon.classList.add('fas', 'fa-heart');
                    if (post.isLiked) {
                        likeIcon.classList.add('liked');
                    }
                    const likeCount = document.createElement('span');
                    likeCount.classList.add('like-count');
                    likeCount.textContent = post.likes || 0;
                    likeButton.appendChild(likeIcon);
                    likeButton.appendChild(document.createTextNode(' '));
                    likeButton.appendChild(likeCount);
                    postActions.appendChild(likeButton);
                    likeButton.addEventListener('click', async (event) => {
                        event.stopPropagation();
                        const currentLikes = parseInt(likeCount.textContent);
                        const isLiked = likeIcon.classList.contains('liked');
                        try {
                            const response = await fetch('api/toggle_like.php', {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/json' },
                                body: JSON.stringify({ post_id: post.id })
                            });
                            const result = await response.json();
                            if (result.success) {
                                if (result.action === 'liked') {
                                    likeCount.textContent = currentLikes + 1;
                                    likeIcon.classList.add('liked');
                                } else {
                                    likeCount.textContent = currentLikes - 1;
                                    likeIcon.classList.remove('liked');
                                }
                            } else {
                                throw new Error(result.message || 'Erro ao curtir/descurtir.');
                            }
                        } catch (error) {
                            console.error('Erro na ação de curtir:', error);
                            alert('Não foi possível realizar a ação de curtir.');
                        }
                    });


                    const commentButton = document.createElement('button');
                    commentButton.classList.add('comment-button');
                    const commentIcon = document.createElement('i');
                    commentIcon.classList.add('fas', 'fa-comment-dots');
                    const commentCount = document.createElement('span');
                    commentCount.classList.add('comment-count');
                    commentCount.textContent = post.commentsCount || 0;
                    commentButton.appendChild(commentIcon);
                    commentButton.appendChild(document.createTextNode(' '));
                    commentButton.appendChild(commentCount);
                    postActions.appendChild(commentButton);
                    commentButton.addEventListener('click', (event) => {
                        event.stopPropagation();
                        openCommentModal(post.id, post.comments);
                    });
                    newPostFullCard.appendChild(postActions);

                    const postOptionsBtn = document.createElement('button');
                    postOptionsBtn.classList.add('post-options-btn');
                    postOptionsBtn.innerHTML = '<i class="fas fa-ellipsis-v"></i>';
                    newPostFullCard.appendChild(postOptionsBtn);

                    const postOptionsMenu = document.createElement('div');
                    postOptionsMenu.classList.add('post-options-menu');

                    const editPostOption = document.createElement('button');
                    editPostOption.innerHTML = '<i class="fas fa-edit"></i> Editar';
                    editPostOption.addEventListener('click', (event) => {
                        event.stopPropagation();
                        postOptionsMenu.style.display = 'none';
                        openEditPostModal(newPostFullCard, post); // Passa o postData original
                    });
                    postOptionsMenu.appendChild(editPostOption);

                    const deletePostOption = document.createElement('button');
                    deletePostOption.classList.add('delete-option');
                    deletePostOption.innerHTML = '<i class="fas fa-trash-alt"></i> Excluir';
                    deletePostOption.addEventListener('click', async (event) => {
                        event.stopPropagation();
                        postOptionsMenu.style.display = 'none';
                        if (confirm('Tem certeza que deseja excluir esta publicação? Esta ação é irreversível.')) {
                            await deletePost(newPostFullCard);
                        }
                    });
                    postOptionsMenu.appendChild(deletePostOption);
                    newPostFullCard.appendChild(postOptionsMenu);

                    postOptionsBtn.addEventListener('click', (event) => {
                        event.stopPropagation();
                        document.querySelectorAll('.post-options-menu').forEach(menu => {
                            if (menu !== postOptionsMenu) {
                                menu.style.display = 'none';
                            }
                        });
                        postOptionsMenu.style.display = postOptionsMenu.style.display === 'flex' ? 'none' : 'flex';
                    });

                    // Insere o post depois do addPostCard
                    postsGrid.insertBefore(newPostFullCard, addPostCardElement.nextSibling);
                });
                
            } else {
                console.error('Erro ao carregar publicações:', data.message);
            }
        } catch (error) {
            console.error('Erro de rede ao carregar publicações:', error);
        }
    }


    // --- LÓGICA DO MODAL DE COMENTÁRIOS ---

    function openCommentModal(postId, comments = []) {
        currentOpenPostId = postId;
        commentList.innerHTML = '';

        if (comments.length === 0) {
            const noComments = document.createElement('li');
            noComments.textContent = 'Nenhum comentário ainda. Seja o primeiro!';
            commentList.appendChild(noComments);
        } else {
            comments.forEach(comment => {
                addCommentToCommentList(comment, postId);
            });
        }
        commentModal.style.display = 'flex';
        newCommentInput.value = '';
    }

    function addCommentToCommentList(commentData, postId) {
        const commentItem = document.createElement('li');
        commentItem.classList.add('comment-item');
        commentItem.dataset.commentId = commentData.id;
        commentItem.dataset.postId = postId;

        const commentTextContent = document.createElement('div');
        commentTextContent.classList.add('comment-text-content');
        commentTextContent.innerHTML = `<strong>${commentData.user}:</strong> ${commentData.text}`;
        commentItem.appendChild(commentTextContent);

        const commentEditInput = document.createElement('input');
        commentEditInput.type = 'text';
        commentEditInput.classList.add('comment-edit-input');
        commentEditInput.value = commentData.text;
        commentItem.appendChild(commentEditInput);

        const commentActions = document.createElement('div');
        commentActions.classList.add('comment-actions');

        const editCommentBtn = document.createElement('button');
        editCommentBtn.classList.add('edit-comment-btn');
        editCommentBtn.innerHTML = '<i class="fas fa-pencil-alt"></i>';
        commentActions.appendChild(editCommentBtn);

        const deleteCommentBtn = document.createElement('button');
        deleteCommentBtn.classList.add('delete-comment-btn');
        deleteCommentBtn.innerHTML = '<i class="fas fa-trash-alt"></i>';
        commentActions.appendChild(deleteCommentBtn);

        commentItem.appendChild(commentActions);
        
        commentList.appendChild(commentItem);

        editCommentBtn.addEventListener('click', () => {
            commentItem.classList.add('editing');
            commentEditInput.focus();
            commentEditInput.onblur = () => saveCommentEdit(commentItem, commentEditInput.value);
            commentEditInput.onkeydown = (e) => {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    saveCommentEdit(commentItem, commentEditInput.value);
                }
            };
        });

        deleteCommentBtn.addEventListener('click', () => {
            if (confirm('Tem certeza que deseja excluir este comentário?')) {
                deleteComment(commentItem);
            }
        });
    }

    async function saveCommentEdit(commentItem, newText) {
        const commentId = commentItem.dataset.commentId;
        const oldTextElement = commentItem.querySelector('.comment-text-content');
        const userPart = oldTextElement.querySelector('strong').textContent;
        const oldText = oldTextElement.textContent.replace(`${userPart}: `, '').trim();
        
        if (newText === oldText) {
            commentItem.classList.remove('editing');
            return;
        }

        try {
            const response = await fetch('api/update_comment.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ comment_id: commentId, new_comment_text: newText })
            });
            const result = await response.json();

            if (result.success) {
                oldTextElement.innerHTML = `<strong>${userPart}:</strong> ${newText}`;
                commentItem.classList.remove('editing');
            } else {
                throw new Error(result.message || 'Erro ao atualizar comentário.');
            }
        } catch (error) {
            console.error('Erro de rede ao editar comentário:', error);
            alert('Erro de rede ao editar comentário.');
            commentItem.classList.remove('editing');
        }
    }

    async function deleteComment(commentItem) {
        const postId = commentItem.dataset.postId;
        const commentId = commentItem.dataset.commentId;

        try {
            const response = await fetch('api/delete_comment.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ comment_id: commentId })
            });
            const result = await response.json();

            if (result.success) {
                commentItem.remove();

                const postElement = document.querySelector(`.post-full-card[data-post-id="${postId}"]`);
                if (postElement) {
                    const commentCountSpan = postElement.querySelector('.comment-count');
                    if (commentCountSpan) {
                        commentCountSpan.textContent = parseInt(commentCountSpan.textContent) - 1;
                    }
                }
                if (commentList.children.length === 0) {
                    const noComments = document.createElement('li');
                    noComments.textContent = 'Nenhum comentário ainda. Seja o primeiro!';
                    commentList.appendChild(noComments);
                }
            } else {
                throw new Error(result.message || 'Erro ao excluir comentário.');
            }
        } catch (error) {
            console.error('Erro de rede ao excluir comentário:', error);
            alert('Erro de rede ao excluir comentário.');
        }
    }


    closeCommentModalBtn.addEventListener('click', () => {
        commentModal.style.display = 'none';
        currentOpenPostId = null;
    });

    sendCommentBtn.addEventListener('click', async () => {
        const commentText = newCommentInput.value.trim();
        if (commentText && currentOpenPostId) {
            try {
                const response = await fetch('api/add_comment.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        post_id: currentOpenPostId,
                        comment_text: commentText
                    })
                });
                const result = await response.json();

                if (result.success) {
                    addCommentToCommentList(result.comment, currentOpenPostId);
                    newCommentInput.value = '';

                    const postElement = document.querySelector(`.post-full-card[data-post-id="${currentOpenPostId}"]`);
                    if (postElement) {
                        const commentCountSpan = postElement.querySelector('.comment-count');
                        if (commentCountSpan) {
                            commentCountSpan.textContent = parseInt(commentCountSpan.textContent) + 1;
                        }
                    }
                } else {
                    throw new Error(result.message || 'Erro ao adicionar comentário.');
                }
            } catch (error) {
                console.error('Erro ao enviar comentário:', error);
                alert('Não foi possível adicionar o comentário.');
            }
        }
    });

    // --- LÓGICA DO MODAL DE EDIÇÃO DE POST ---
    editPostMediaInput.addEventListener('change', (e) => {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = (event) => {
                if (file.type.startsWith('image/')) {
                    editMediaPreviewImage.src = event.target.result;
                    editMediaPreviewImage.style.display = 'block';
                    editMediaPreviewVideo.style.display = 'none';
                } else if (file.type.startsWith('video/')) {
                    editMediaPreviewVideo.src = event.target.result;
                    editMediaPreviewVideo.style.display = 'block';
                    editMediaPreviewImage.style.display = 'none';
                }
            };
            reader.readAsDataURL(file);
        } else {
            editMediaPreviewImage.style.display = 'none';
            editMediaPreviewVideo.style.display = 'none';
        }
    });

    function openEditPostModal(postElement, postData) {
        currentEditingPostElement = postElement;

        editPostDescriptionInput.value = postData.description || '';
        editPostMediaInput.value = '';

        if (postData.mediaType === 'image' && postData.mediaUrl) {
            editMediaPreviewImage.src = postData.mediaUrl;
            editMediaPreviewImage.style.display = 'block';
            editMediaPreviewVideo.style.display = 'none';
        } else if (postData.mediaType === 'video' && postData.mediaUrl) {
            editMediaPreviewVideo.src = postData.mediaUrl;
            editMediaPreviewVideo.style.display = 'block';
            editMediaPreviewImage.style.display = 'none';
        } else {
            editMediaPreviewImage.style.display = 'none';
            editMediaPreviewVideo.style.display = 'none';
        }

        editPostModal.style.display = 'flex';
    }

    closeEditPostModalBtn.addEventListener('click', () => {
        editPostModal.style.display = 'none';
        currentEditingPostElement = null;
    });

    cancelEditPostBtn.addEventListener('click', () => {
        editPostModal.style.display = 'none';
        currentEditingPostElement = null;
    });

    saveEditedPostBtn.addEventListener('click', async () => {
        if (!currentEditingPostElement) return;

        const postId = currentEditingPostElement.dataset.postId;
        const newDescription = editPostDescriptionInput.value.trim();
        const newFile = editPostMediaInput.files[0];

        const formData = new FormData();
        formData.append('post_id', postId);
        formData.append('description', newDescription);
        if (newFile) {
            formData.append('media_file', newFile);
        }
        formData.append('user_id', currentUserId);

        try {
            const response = await fetch('api/update_post.php', {
                method: 'POST',
                body: formData
            });
            const result = await response.json();

            if (response.ok && result.success) {
                const captionElement = currentEditingPostElement.querySelector('.post-caption');
                if (captionElement) {
                    captionElement.textContent = newDescription;
                } else if (newDescription) {
                    const newCaption = document.createElement('p');
                    newCaption.classList.add('post-caption');
                    newCaption.textContent = newDescription;
                    currentEditingPostElement.appendChild(newCaption);
                } else {
                    if (captionElement) captionElement.remove();
                }

                if (newFile || (result.updated_media_url && result.updated_media_url !== currentEditingPostElement.querySelector('.post-item img, .post-item video')?.src)) {
                    const mediaContainer = currentEditingPostElement.querySelector('.post-item');
                    const oldMediaElement = mediaContainer.querySelector('img, video');

                    if (oldMediaElement) {
                        oldMediaElement.remove();
                    }

                    let newMedia;
                    const finalMediaUrl = result.updated_media_url || URL.createObjectURL(newFile);
                    const finalMediaType = result.updated_media_type || (newFile && newFile.type.startsWith('image/') ? 'image' : 'video');

                    if (finalMediaType === 'image') {
                        newMedia = document.createElement('img');
                        newMedia.src = finalMediaUrl;
                        newMedia.alt = newDescription || 'Publicação de imagem';
                    } else if (finalMediaType === 'video') {
                        newMedia = document.createElement('video');
                        newMedia.src = finalMediaUrl;
                        newMedia.controls = true;
                        newMedia.muted = true;
                        newMedia.autoplay = false;
                    }
                    if (newMedia) {
                        mediaContainer.insertBefore(newMedia, mediaContainer.firstChild);
                    }
                }
                
                alert('Publicação atualizada com sucesso!');
                editPostModal.style.display = 'none';
                currentEditingPostElement = null;
            } else {
                throw new Error(result.message || 'Erro desconhecido ao atualizar publicação.');
            }
        } catch (error) {
            console.error('Erro na atualização do post:', error);
            alert('Não foi possível atualizar a publicação: ' + error.message);
        }
    });

    function deletePost(postElement) {
        const postId = postElement.dataset.postId;
        
        fetch('api/delete_post.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ post_id: postId, user_id: currentUserId })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                postElement.remove();
                alert('Publicação excluída com sucesso!');
            } else {
                alert('Erro ao excluir publicação: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Erro de rede ao excluir post:', error);
            alert('Erro de rede ao excluir publicação.');
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        if(profilePicture){
            profilePicture.src = '';    
        }

        toggleEditMode(false);    
        loadProfile();
        loadPosts();    
    });
    
</script>
</body>
</html>