<?php
session_start(); // Inicia a sessão para que esta página saiba se o usuário está logado
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atletas</title>
    <link href="style.css" rel="stylesheet"> 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        /* --- Reset Básico e Estilos Gerais --- */
        html, body {
            margin: 0;
            padding: 0;
            width: 100%;
            height: 100%;
            font-family: sans-serif;
            background-color: #f2f2f2;
            color: #333;
        }

        /* --- Header (Retângulo Preto do Topo) --- */
        header {
            display: flex;
            align-items: center; 
            justify-content: space-between;
            padding: 8px 30px;
            background-color: #000000;
            position: sticky;
            top: 0;
            z-index: 1000;
            height: 80px; /* Ajustado para consistência com inicio.php */
        }

        header .logo img {
            height: 65px; /* Ajustado para consistência com inicio.php */
            width: auto;
        }

        /* Estilos do grupo de navegação principal (logo + título) */
        .header-left-group {
            display: flex;
            align-items: center;
            gap: 20px; /* Espaçamento entre logo e título */
        }
        .header-left-group h1 { /* Título "Atletas" ao lado da logo */
            color: yellow;
            margin: 0;
            font-size: 1.8rem; /* Ajustado para consistência */
            white-space: nowrap;
        }

        /* Estilo para o grupo de botões à direita (Voltar, Sair, Meu Perfil) */
        .header-buttons-group {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .header-buttons-group button {
            background-color: black;
            color: white;
            border: 2px solid yellow;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease;
            white-space: nowrap;
        }
        .header-buttons-group button:hover {
            background-color: yellow;
            color: black;
            border-color: yellow;
        }

        .welcome-message {
            color: white;
            font-weight: bold;
            margin-right: 15px;
            white-space: nowrap;
        }

        /* --- Barra de Navegação de Busca (.navbar) --- */
        .navbar {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background-color: #ffffff;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }

        .navbar input {
            padding: 10px;
            width: 300px;
            border-radius: 20px 0 0 20px;
            border: 1px solid #ccc;
            outline: none;
            font-size: 1rem;
        }

        .navbar button {
            padding: 10px 15px;
            border: 1px solid #ccc;
            border-left: none;
            background-color: #eee;
            border-radius: 0 20px 20px 0;
            cursor: pointer;
            font-size: 1rem;
            transition: background-color 0.3s ease;
        }

        .navbar button:hover {
            background-color: #ddd;
        }

        /* --- Container de Cards (Atletas) --- */
        .cards-container {
            display: flex;
            justify-content: center;
            gap: 25px;
            margin-top: 40px;
            padding: 0 20px 50px;
            flex-wrap: wrap;
        }

        .card {
            background-color: #000;
            width: 280px;
            height: 350px;
            border-radius: 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            display: flex;
            flex-direction: column;
            overflow: hidden;
            color: white;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            text-decoration: none;
        }

        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
        }

        .card-top {
            flex: 1;
            width: 100%;
            overflow: hidden;
            border-top-left-radius: 20px;
            border-top-right-radius: 20px;
        }

        .card-top img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            border-top-left-radius: 20px;
            border-top-right-radius: 20px;
        }

        .card-bottom {
            text-align: center;
            padding: 15px 10px;
            background-color: #333;
            border-bottom-left-radius: 20px;
            border-bottom-right-radius: 20px;
        }

        .card-bottom p {
            margin: 5px 0;
            font-size: 1.1rem;
            font-weight: bold;
        }

        .card-bottom p.sport {
            font-size: 0.9rem;
            color: #ccc;
        }

        .message {
            text-align: center;
            margin-top: 30px;
            font-size: 1.2rem;
            font-weight: bold;
        }

        .message.error {
            color: red;
        }

        .message.info {
            color: gray;
        }

        /* --- Media Queries (Responsividade) --- */
        @media (max-width: 768px) {
            header {
                flex-direction: column;
                padding: 15px;
                height: auto;
            }
            .header-left-group {
                flex-direction: column;
                gap: 5px;
                text-align: center;
                width: 100%;
            }
            header h1 {
                font-size: 1.5rem;
            }
            .header-buttons-group { /* Corrigido para este seletor */
                margin-top: 10px; /* Espaçamento após o título/logo quando empilhado */
                flex-wrap: wrap;
                justify-content: center;
            }
            .navbar input {
                width: 70%;
            }
            .cards-container {
                flex-direction: column;
                align-items: center;
            }
            .card {
                width: 90%;
                max-width: 300px;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="header-left-group">
            <a href="inicio.php" class="logo"> <img src="img/Prosportes.png.png" alt="Logo Prosportes">
            </a>
            <h1>Atletas</h1>
        </div>
        
        <div class="header-buttons-group"> <?php
            // Lógica PHP para exibir botões condicionalmente no cabeçalho
            if (isset($_SESSION['user_id'])) {
                $username = $_SESSION['username'] ?? 'Usuário';
                $user_id = $_SESSION['user_id'];
            ?>
                <span class="welcome-message">Bem-vindo, <?php echo htmlspecialchars($username); ?>!</span>
                <a href="Pagina_atleta.php?user_id=<?php echo htmlspecialchars($user_id); ?>">
                    <button>Meu Perfil</button>
                </a>
                <a href="logout.php">
                    <button>Sair</button>
                </a>
            <?php
            } else {
            ?>
                <a href="Cadastrar.php">
                    <button>Cadastrar</button>
                </a>
                <a href="Entrar.php">
                    <button>Entrar</button>
                </a>
            <?php
            }
            ?>
        </div>
    </header>

    <nav class="navbar">
        <input type="text" id="searchInput" placeholder="Pesquise seu atleta">
        <button id="searchBtn">🔍</button>
    </nav>

    <main class="cards-container" id="atletasContainer">
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const atletasContainer = document.getElementById('atletasContainer');
        let todosAtletas = []; // Array para armazenar todos os atletas carregados do backend

        // Função para criar um card de atleta
        function criarCardAtleta(atleta) {
            const cardLink = document.createElement('a');
            cardLink.style.textDecoration = 'none';
            cardLink.style.color = 'inherit';
            cardLink.href = `Pagina_atleta.php?user_id=${atleta.user_id}`; // Link para o perfil do atleta

            const card = document.createElement('div');
            card.classList.add('card');

            const cardTop = document.createElement('div');
            cardTop.classList.add('card-top');
            const img = document.createElement('img');
            img.src = atleta.foto_perfil_url || 'https://via.placeholder.com/280x200/000000/FFFFFF?text=Sem+Foto'; // Use foto_perfil_url
            img.alt = atleta.nome_completo; // Use nome_completo
            cardTop.appendChild(img);

            const cardBottom = document.createElement('div');
            cardBottom.classList.add('card-bottom');
            const pName = document.createElement('p');
            pName.classList.add('name');
            pName.textContent = atleta.nome_completo; // Use nome_completo
            const pSport = document.createElement('p');
            pSport.classList.add('sport');
            pSport.textContent = atleta.modalidade;
            cardBottom.appendChild(pName);
            cardBottom.appendChild(pSport);

            card.appendChild(cardTop);
            card.appendChild(cardBottom);
            cardLink.appendChild(card);

            return cardLink;
        }

        // Função para carregar os atletas do backend
        function carregarAtletas() {
            // Supondo que você tem um `get_all_athletes.php` ou similar na pasta `api/`
            // Que busca `user_id, nome_completo, modalidade, foto_perfil_url` da tabela `perfis_atletas`
            fetch('api/get_all_athletes.php') // Exemplo: crie este arquivo!
                .then(response => {
                    if (!response.ok) {
                        return response.text().then(text => {
                            throw new Error(`Erro HTTP! Status: ${response.status}. Resposta: ${text}`);
                        });
                    }
                    return response.json();
                })
                .then(data => {
                    todosAtletas = data;
                    exibirAtletas(todosAtletas);
                })
                .catch(error => {
                    console.error('Erro ao carregar os atletas:', error);
                    atletasContainer.innerHTML = '<p class="message error">Erro ao carregar os atletas.</p>';
                });
        }

        function exibirAtletas(atletasParaExibir) {
            atletasContainer.innerHTML = '';
            if (atletasParaExibir.length === 0) {
                atletasContainer.innerHTML = '<p class="message info">Nenhum atleta encontrado.</p>';
                return;
            }
            atletasParaExibir.forEach(atleta => {
                const card = criarCardAtleta(atleta);
                atletasContainer.appendChild(card);
            });
        }

        // --- Lógica de Busca ---
        document.getElementById('searchBtn').addEventListener('click', function () {
            const input = document.getElementById('searchInput').value.toLowerCase().trim();
            
            const atletasFiltrados = todosAtletas.filter(atleta => {
                const name = atleta.nome_completo.toLowerCase(); // Use nome_completo
                const sport = atleta.modalidade.toLowerCase();
                return name.includes(input) || sport.includes(input);
            });
            
            exibirAtletas(atletasFiltrados);
        });

        document.getElementById('searchInput').addEventListener('keyup', function (event) {
            if (event.key === 'Enter') {
                document.getElementById('searchBtn').click();
            }
        });

        document.addEventListener('DOMContentLoaded', carregarAtletas);
    </script>
</body>
</html>