<div class="container">

    <!-- Outer Row -->
    <div class="row justify-content-center">

        <div class="col-lg-7">

            <div class="card o-hidden border-0 shadow-lg my-5">
                <div class="card-body p-0">
                    <!-- Nested Row within Card Body -->
                    <div class="row">

                        <div class="col-lg">
                            <div class="p-5">
                                <div class="text-center">
                                    <h1 class="h1 mb-4">
                                        <a href="<?= base_url('Home') ?>"
                                            style="color: #FFD100; font-weight: bold;">SILAS</a>
                                    </h1>
                                    <h1 class="h4 text-gray-900 mb-4">Login Page</h1>
                                </div>

                                <?= $this->session->flashdata('message'); ?>

                                <form class="user" method="post" action="<?= base_url('Auth'); ?>">
                                    <div class="form-group">
                                        <input type="text" class="form-control form-control-user" id="email"
                                            name="email" placeholder="Enter Email Address..."
                                            value="<?= set_value('email'); ?>">
                                        <?= form_error('email', '<small class="text-danger pl-3">', '</small>') ?>
                                    </div>
                                    <div class="form-group">
                                        <input type="password" class="form-control form-control-user" id="password"
                                            name="password" placeholder="Password">
                                        <?= form_error('password', '<small class="text-danger pl-3">', '</small>') ?>
                                    </div>
                                    <button type="submit" class="btn btn-user btn-block"
                                        style="background-color: #FFD100; border-color: #FFD100; color: #000;">
                                        Login
                                    </button>

                                </form>
                                <hr>
                                <div class="text-center">
                                    <a class="small"
                                        href="https://wa.me/628812251733?text=Halo+Admin,+saya+lupa+password">
                                        Forgot Password?
                                    </a>
                                </div>

                                <div class="text-center">
                                    <a class="small" href="<?= base_url('auth/perpanjangan'); ?>">KTA Expired? Ajukan
                                        Perpanjangan di sini</a>
                                </div>

                                <div class="text-center">
                                    <a class="small" href="<?= base_url('auth/registrasi'); ?>">Create an Account!</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>

</div>