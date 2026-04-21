@extends('templateAdmin')

@section('content')

	<div class="main-container">
		<div class="pd-ltr-20">
            <div class="container">
                <div class="row">
                  <div class="col-md-4">
                    <div class="mb-4 text-center text-white rounded card bg-primary">
                      <div class="card-header rounded-top">
                        <h5 class="card-title">Nombre d utilisateurs</h5>
                      </div>
                      <div class="card-body rounded-bottom">
                        <a href="#" class="text-white card-text text-decoration-none">Voir toutes les utilisateurs</a>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="mb-4 text-center text-white rounded card bg-danger">
                      <div class="card-header rounded-top">
                        <h5 class="card-title">Articles disponibles</h5>
                      </div>
                      <div class="card-body rounded-bottom">
                        <a href="#" class="text-white card-text text-decoration-none">Voir toutes les articles </a>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="mb-4 text-center text-white rounded card bg-secondary">
                      <div class="card-header rounded-top">
                        <h5 class="card-title">Notifications</h5>
                      </div>
                      <div class="card-body rounded-bottom">
                        <a href="#" class="text-white card-text text-decoration-none">Voir les notifications</a>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="row">
                  {{--  <div class="col-md-4">
                    <div class="mb-4 text-center text-white rounded card bg-warning">
                      <div class="card-header rounded-top">
                        <h5 class="card-title">Trocs en cours</h5>
                      </div>
                      <div class="card-body rounded-bottom">
                        <a href="#" class="text-white card-text text-decoration-none">Voir la liste des trocs </a>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="mb-4 text-center text-white rounded card bg-danger">
                      <div class="card-header rounded-top">
                        <h5 class="card-title">Les inscrits</h5>
                      </div>
                      <div class="card-body rounded-bottom">
                        <a href="#" class="text-white card-text text-decoration-none">Voir toutes les inscrits</a>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-4">  --}}
                    {{--  <div class="mb-4 text-center text-white rounded card bg-secondary">
                      <div class="card-header rounded-top">
                        <h5 class="card-title">Listes Des Paiements</h5>
                      </div>
                      <div class="card-body rounded-bottom">
                        <a href="#" class="text-white card-text text-decoration-none">Afficher les paiements</a>
                      </div>
                    </div>  --}}
                  </div>
                </div>
              </div>
		</div>
	</div>
@endsection
