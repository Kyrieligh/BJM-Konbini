<div>
    <button type="button" class="btn btn-dark btn-sm mx-1" data-toggle="modal" data-target="#formResetPassword{{ $id }}">
        <i class="fas fa-lock-open"></i>
    </button>

    <div class="modal fade" id="formResetPassword{{ $id }}">
        <form action="{{ route('users.reset-password', $id) }}" method="POST">
            @csrf
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Form Reset Password</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <p>Ketika user direset, maka password user tersebut akan menjadi default yaitu <strong>12345678</strong></p>
                    </div>
                    <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger">Reset Password</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>