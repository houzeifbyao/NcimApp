@extends('templateAdmin')
@section('content')
    <div class="main-container">
        <div class="pd-ltr-20 xs-pd-20-10">
            <div class="min-height-200px">
                <div class="page-header">
                    <div class="row">
                        <div class="col-md-6 col-sm-12">
                            <div class="title">
                                <h4>PUBLIER UNE FORMATION</h4>
                            </div>
                        </div>
                        <div class="text-right col-md-6 col-sm-12">
                            <div class="dropdown">
                                <a class="btn btn-primary dropdown-toggle" href="#" role="button">
                                    Menu
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="pd-20 card-box mb-30">
                    <div class="clearfix">
                        <h4 class="text-blue h4">Remplissez le formulaire suivant:</h4>
                    </div>

                    {{-- Formulaire pour publier une annonce --}}
                    <div class="wizard-content">
                        <form class="tab-wizard wizard-circle wizard" action="{{route('storeAnnonce')}}" method="post" enctype="multipart/form-data">
                            @csrf
                            <!-- Étape 1: Titre et date -->
                            <h5>Titre et date de publication</h5>
                            <section>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label >Titre :</label>
                                            <input type="text" class="form-control" name="titre" id="titre" required>
                                            <div class="error"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label >Date :</label>
                                            <input type="date" class="form-control" name="date" id="date" placeholder="Choississez la date" required>
                                            <div class="error"></div>
                                        </div>
                                    </div>
                                </div>
                            </section>

                            <!-- Étape 2: Description -->
                            <h5>Description</h5>
                            <section>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <textarea class="textarea_editor form-control border-radius-0" name="description" id="description" placeholder="Saisissez votre texte ..." required></textarea>
                                            <div class="error"></div>
                                        </div>
                                    </div>
                                </div>
                            </section>

                            <!-- Étape 3: Image -->
                            <h5>Image</h5>
                            <section>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Importer une image</label>
                                            <input type="file" name="image" required>
                                            <div class="error"></div>
                                        </div>
                                    </div>
                                </div>
                            </section>
                            {{-- <button type="submit" class="model_bt btn btn-primary">Publier</button> --}}
                        </form>
                    </div>
                </div>

                <!-- Modal de succès -->
                <!-- <div class="modal fade" id="success-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                            <div class="text-center modal-body font-18">
                                <h3 class="mb-20">Annonce publiée!</h3>
                                <div class="text-center mb-30"><img src="{{asset('admin/vendors/images/success.png')}}"></div>
                                Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod
                            </div>
                            <div class="modal-footer justify-content-center">
                                <button type="button" class="btn btn-primary" data-dismiss="modal">Ok</button>
                            </div>
                        </div>
                    </div>
                </div> -->
                <!-- Fin du modal de succès -->
            </div>
        </div>
    </div>
@endsection
@section('scripts')
@if(Session::has('success'))
<!-- <script>
    toastr.success("{{Session::get('success')}}", {
        positionClass: "toast-top-right",
        closeButton: true,
        progressBar: true,
        timeOut: 5000,
        extendedTimeOut: 2000,
    });
</script> -->

<script>
    toastr.success("{{ Session::get('success') }}", "Succès", {
        positionClass: "toast-top-right",
        closeButton: true,
        progressBar: true,
        timeOut: 5000,
        extendedTimeOut: 2000,
        tapToDismiss: false, // Optionnel : empêche la fermeture en cliquant sur la notification
    });
</script>

@endif
@endsection
