<div>
    Olá <strong> {{ $userName }} </strong>! Você foi convidado para criar seu usuário no site da LACCRIM no cargo de <b> {{ $userRole }} </b>. 
    Para continuar, por favor clique no link abaixo e confirme seu cadastro: 
    <br>
    <a href="{{ $userCreationLink }}" target="_blank"> {{ $userCreationLink }} <\a>
    <br>
    Seja bem vindo!
</div>
