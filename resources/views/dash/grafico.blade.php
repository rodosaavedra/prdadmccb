<ul class="nav nav-tabs" id="myTab1" role="tablist">
    <li class="nav-item">
        <a class="nav-link active" id="home-tab1" data-toggle="tab" href="#home1" role="tab" aria-controls="home"
            aria-selected="true">por Estados</a>
    </li>
    <li class="nav-item">
        <a class="nav-link" id="profile-tab1" data-toggle="tab" href="#profile1" role="tab" aria-controls="profile"
            aria-selected="false">Resumen gral</a>
    </li>
    <li class="nav-item">
        <a class="nav-link" id="messages-tab1" data-toggle="tab" href="#messages1" role="tab"
            aria-controls="messages" aria-selected="false">por Genero</a>
    </li>
    <li class="nav-item">
        <a class="nav-link" id="settings-tab1" data-toggle="tab" href="#settings1" role="tab"
            aria-controls="settings" aria-selected="false">por Clasificacion</a>
    </li>
</ul>
<div class="tab-content">
    <div class="tab-pane active" id="home1" role="tabpanel" aria-labelledby="home-tab">
        <br>
        @include('dash.grafico2')
    </div>
    <div class="tab-pane" id="profile1" role="tabpanel" aria-labelledby="profile-tab">
        <br>
        @include('dash.grafico1')
    </div>
    <div class="tab-pane" id="messages1" role="tabpanel" aria-labelledby="messages-tab">
        <br>
        @include('dash.grafico3')
    </div>
    <div class="tab-pane" id="settings1" role="tabpanel" aria-labelledby="settings-tab">
        @include('dash.grafico4')
    </div>
</div>
