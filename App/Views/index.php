<section>
    <h2>Bem-vindo</h2>
    <h2>Dados variáveis recebidos</h2>
    <p><?php echo $imagem; ?></p>
    <p><?php echo $nome; ?></p>

    <ul>
    <?php
    foreach($parametros2 as $parametro)
    {
    ?>    
        <li>ID: <?php echo $parametro['id']; ?> - Nome: <?php echo $parametro['nome'];?></li>
    <?php
    }
    ?>
    </ul>

    <h2>Conteúdo</h2>    
    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aenean a luctus lectus, in tempor justo. Morbi eget ligula in lectus commodo dapibus. Proin turpis ipsum, varius eu iaculis ac, efficitur varius augue. Etiam posuere vulputate nisl ac laoreet. Vestibulum tempus ultrices odio in ornare. Nam et leo in ex feugiat pharetra sed vel eros. Sed efficitur rutrum purus nec vestibulum. Donec euismod augue sit amet est suscipit finibus.</p>
    <p>Suspendisse euismod accumsan mi non facilisis. Proin aliquet neque eget molestie tincidunt. Quisque quis sapien sed ipsum auctor condimentum. Maecenas sapien justo, sagittis eget dui ac, aliquet suscipit nisi. Curabitur tellus dui, aliquet ac libero et, auctor lobortis tortor. Pellentesque vel justo turpis. Donec tristique purus odio, eget eleifend odio placerat sed. Nullam varius enim lorem, at eleifend nulla vulputate sed. Fusce vel ipsum eget massa consectetur pretium. Proin eu est vel sapien placerat hendrerit. Sed sapien ante, accumsan eget purus non, vulputate dignissim ante. Sed diam ipsum, malesuada in lobortis eget, commodo dictum lectus. Vivamus dignissim ante a nunc pharetra ultricies. Praesent non lobortis dui. Morbi erat ipsum, posuere non egestas nec, pretium ut sem. Pellentesque tincidunt congue lobortis.</p>
</section>