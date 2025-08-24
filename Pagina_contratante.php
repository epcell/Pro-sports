<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil do Contratante</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        /* Estilos base */
        body {
            background-color: #f0f2f5;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
        }

        .profile-container {
            width: 100%;
            max-width: 800px;
            background-color: #fff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            margin: 20px;
            overflow: hidden;
            text-align: center;
        }

        .profile-header {
            padding: 20px;
            background-color: #fff;
            position: relative;
        }

        .profile-picture-wrapper {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            overflow: hidden;
            margin: -75px auto 10px;
            border: 4px solid #fff;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
            position: relative;
            z-index: 10;
        }
        
        .profile-picture {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .profile-info {
            padding-top: 10px;
        }

        #contratanteName, #usernameText {
            font-weight: bold;
            font-size: 1.5em;
            margin: 5px 0;
        }
        #usernameText {
            color: #8e8e8e;
            font-size: 1em;
            font-weight: normal;
        }

        .profile-bio, .profile-sport {
            margin: 10px 0;
            color: #555;
        }
        .profile-bio i, .profile-sport i {
            margin-right: 5px;
            color: #007bff;
        }

        .contact-links {
            margin-top: 20px;
            display: flex;
            justify-content: center;
            gap: 15px;
        }
        .contact-links a {
            color: #007bff;
            font-size: 1.5em;
            text-decoration: none;
            transition: color 0.3s;
        }
        .contact-links a:hover {
            color: #0056b3;
        }
        .contact-links a[href="#"] {
            color: #ccc;
            cursor: default;
        }

        .posts-section {
            padding: 20px;
            background-color: #f9f9f9;
            border-top: 1px solid #ddd;
        }

        .posts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
        }

        .post-full-card {
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }
        .post-item img,
        .post-item video {
            width: 100%;
            height: 250px;
            object-fit: cover;
            display: block;
        }

        .post-caption {
            padding: 10px;
            font-size: 0.9em;
            color: #333;
        }
        
        .profile-footer {
            padding: 15px;
            background-color: #f1f1f1;
            color: #555;
            font-size: 0.8em;
            text-align: center;
            border-top: 1px solid #e7e7e7;
        }
    </style>
</head>
<body>
    <div class="profile-container" id="profileContainer">
        <header class="profile-header">
            <div class="profile-picture-wrapper">
                <img id="profilePicture" class="profile-picture" src="img/branco.jpegcv" alt="Foto de Perfil">
            </div>
            
            <div class="profile-info">
                <h1 id="contratanteName">Nome da Empresa</h1>
                <p class="profile-username" id="usernameText">@usuario_empresa</p>
                <p class="profile-bio" id="bioText"><i class="fas fa-briefcase"></i> Biografia da empresa...</p>
                <p class="profile-sport" id="sectorText"><i class="fas fa-industry"></i> Setor de Atuação</p>
            </div>
            
            <div class="contact-links">
                <a href="#" aria-label="Email" id="emailLink"><i class="fas fa-envelope"></i></a>
                <a href="#" aria-label="WhatsApp" id="whatsappLink"><i class="fab fa-whatsapp"></i></a>
                <a href="#" aria-label="Instagram" id="instagramLink"><i class="fab fa-instagram"></i></a>
            </div>
        </header>

        <section class="posts-section">
            <h2>Publicações</h2>
            <div class="posts-grid" id="postsGrid">
                </div>
        </section>

        <footer class="profile-footer">
            <p>&copy; 2025 Matchup. Todos os direitos reservados.</p>
        </footer>
    </div>
    
    <script>
    // Variável PHP para JavaScript (substitua pelo seu valor de usuário)
    // Este código assume que você está passando o ID do usuário na URL, como em:
    // Pagina_contratante.php?user_id=123
    const urlParams = new URLSearchParams(window.location.search);
    const currentUserId = urlParams.get('user_id');

    // Elementos do DOM
    const profilePicture = document.getElementById('profilePicture');
    const emailLink = document.getElementById('emailLink');
    const whatsappLink = document.getElementById('whatsappLink');
    const instagramLink = document.getElementById('instagramLink');
    const postsGrid = document.getElementById('postsGrid');

    // Mapeamento de campos para facilitar a manipulação do DOM
    const viewFields = {
        contratanteName: document.getElementById('contratanteName'),
        username:        document.getElementById('usernameText'),
        bio:             document.getElementById('bioText'),
        sector:          document.getElementById('sectorText'),
    };

    // Função para carregar o perfil
    async function loadProfile() {
        const userIdToFetch = currentUserId || '1'; // Usar 1 como fallback

        try {
            const resp = await fetch(`api/get_contratante_profile.php?user_id=${userIdToFetch}`);
            const data = await resp.json();

            if (!resp.ok || !data.success) {
                console.warn('Perfil não encontrado. Exibindo dados padrão.');
                viewFields.contratanteName.textContent = 'Nome da Empresa Padrão';
                viewFields.username.textContent = '@usuario_padrao';
                viewFields.bio.textContent = 'Sem biografia.';
                viewFields.sector.textContent = 'Sem setor.';
                return;
            }

            const profile = data.profile;

            viewFields.contratanteName.textContent = profile.nome_empresa || 'Nome da Empresa';
            viewFields.username.textContent = `@${profile.username || 'usuario_empresa'}`;
            viewFields.bio.innerHTML = `<i class="fas fa-briefcase"></i> ${profile.bio || 'Sem biografia.'}`;
            viewFields.sector.innerHTML = `<i class="fas fa-industry"></i> ${profile.setor || 'Sem setor definido.'}`;

            if (profile.foto_perfil_url) {
                profilePicture.src = profile.foto_perfil_url;
            } else {
                profilePicture.src = 'img/branco.jpegcv'; // Imagem padrão
            }

            // Define os links de contato
            emailLink.href = profile.email_contato ? `mailto:${profile.email_contato}` : '#';
            const whatsappNum = profile.whatsapp && !profile.whatsapp.startsWith('55') ? `55${profile.whatsapp}` : profile.whatsapp;
            whatsappLink.href = whatsappNum ? `https://wa.me/${whatsappNum}` : '#';
            const instagramHandle = profile.instagram ? profile.instagram.replace(/^@/, '') : '';
            instagramLink.href = instagramHandle ? `https://www.instagram.com/${instagramHandle}/` : '#';

            loadPosts(userIdToFetch);

        } catch (err) {
            console.error('Erro ao carregar o perfil:', err);
            alert('Não foi possível carregar o perfil.');
        }
    }

    // Função para carregar publicações
    async function loadPosts(userId) {
        postsGrid.innerHTML = '';
        try {
            const resp = await fetch(`api/get_posts_by_user.php?user_id=${userId}`);
            const data = await resp.json();

            if (!resp.ok || !data.success) {
                console.error('Falha ao carregar publicações:', data.message);
                postsGrid.innerHTML = '<p style="text-align:center; color:#8e8e8e;">Nenhuma publicação encontrada.</p>';
                return;
            }

            data.posts.forEach(post => {
                addPostToGrid(post);
            });
        } catch (err) {
            console.error('Erro na requisição Fetch (loadPosts):', err);
            postsGrid.innerHTML = '<p style="text-align:center; color:#8e8e8e;">Erro ao carregar as publicações.</p>';
        }
    }

    // Função para adicionar um post ao grid
    function addPostToGrid(postData) {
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
        
        postsGrid.appendChild(postFullCard);
    }
    
    // Inicia o carregamento quando a página é completamente carregada
    document.addEventListener('DOMContentLoaded', () => {
        loadProfile();
    });
    </script>
</body>
</html>