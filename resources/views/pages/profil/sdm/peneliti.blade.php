@extends('layouts.app')

@section('content')
    <style>
        .content p {
            font-family: Arial, sans-serif;
        }

        .header {
            border-bottom: 2px solid #1B2C47;
            padding-bottom: 0.5rem;
            margin-bottom: 1rem;
        }

        .date {
            color: gray;
            font-size: 0.9rem;
            margin-top: 0.5rem;
        }

        .title-section h1 {
            font-size: 2.2rem;
        }

        /* ===== TABLE ===== */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }

        th {
            font-weight: bold;
            text-align: center;
            background-color: #f2f2f2;
        }

        td:nth-child(1),
        td:nth-child(2) {
            text-align: left;
        }

        td:nth-child(3) {
            text-align: center;
        }

        a {
            color: #0099cc;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>


    <div class="container py-5">
        <br>
        {{-- Navigasi --}}
        <div class="header mb-3">
            <a href="{{ url('/') }}">Beranda ></a>
            <span class="title">Tim Ahli & Penelitian</span>
        </div>

        {{-- Judul --}}
        <div class="title-section mb-5">
            <h1><strong>Tim Ahli & Penelitian</strong></h1>
            <div class="date">04 Agustus 2025, 14:00 | Admin</div>
        </div>

        <h3>TIM AHLI</h3>

        <table>
            <tr>
                <th style="width:50px;">No.</th>
                <th>Nama</th>
                <th style="width:200px;">Unit Kerja</th>
            </tr>

            <tr>
                <td>1</td>
                <td><a href="https://dosen.unand.ac.id/web/detail?kode=-by--d3y5xc632bn12gd72gsby--gt--dw-9oUjk8y7f4590j65"
                        target="_blank">Yosritzal, S.T., M.T., Ph.D.</a></td>
                <td></td>
            </tr>

            <tr>
                <td>2</td>
                <td><a href="https://dosen.unand.ac.id/web/detail?kode=-cx--d3y5xc632bn12gd72gsdw--cx-9oUjk8y7f4590j65"
                        target="_blank">Ir. Bayu Martanto Adji, S.T., M.T., Ph.D.</a></td>
                <td></td>
            </tr>

            <tr>
                <td>3</td>
                <td><a href="https://dosen.unand.ac.id/web/detail?kode=-by--d3y5xc632bn12gd72gsby--dw--az-9oUjk8y7f4590j65"
                        target="_blank">Prof. Dr Elsa Eka Putri, S.T, M.Sc.Eng</a></td>
                <td></td>
            </tr>

            <tr>
                <td>4</td>
                <td><a href="https://dosen.unand.ac.id/web/detail?kode=-az--d3y5xc632bn12gd72gsby--jq--by-9oUjk8y7f4590j65"
                        target="_blank">Ir. Purnawan, M.T., Ph.D.</a></td>
                <td></td>
            </tr>

            <tr>
                <td>5</td>
                <td><a href="https://dosen.unand.ac.id/web/detail?kode=-dw--d3y5xc632bn12gd72gsdw--gt-9oUjk8y7f4590j65"
                        target="_blank">Mahdhivan Syafwan, S.Si, Ph.D</a></td>
                <td></td>
            </tr>

            <tr>
                <td>6</td>
                <td><a href="https://dosen.unand.ac.id/web/detail?kode=-az--d3y5xc632bn12gd72gsdw--ev--gt-9oUjk8y7f4590j65"
                        target="_blank">Hendra Gunawan, M.T</a></td>
                <td></td>
            </tr>

            <tr>
                <td>7</td>
                <td><a href="https://dosen.unand.ac.id/web/detail?kode=-by--d3y5xc632bn12gd72gsjq--jq--gt-9oUjk8y7f4590j65"
                        target="_blank">Dr. Jendrius</a></td>
                <td></td>
            </tr>

            <tr>
                <td>8</td>
                <td><a href="https://dosen.unand.ac.id/web/detail?kode=-by--d3y5xc632bn12gd72gscx--gt--jq-9oUjk8y7f4590j65"
                        target="_blank">Dr Rizki Aziz, S.T, M.T</a></td>
                <td></td>
            </tr>

            <tr>
                <td>9</td>
                <td><a href="https://dosen.unand.ac.id/web/detail?kode=-cx--d3y5xc632bn12gd72gsev--fu--by-9oUjk8y7f4590j65"
                        target="_blank">Wempie Yuliane, MSE., MSi.</a></td>
                <td></td>
            </tr>

            <tr>
                <td>10</td>
                <td><a href="https://dosen.unand.ac.id/web/detail?kode=-az--d3y5xc632bn12gd72gsgt--gt--fu-9oUjk8y7f4590j65"
                        target="_blank">Ir. Muhammad Aminsyah, M.T.</a></td>
                <td></td>
            </tr>

            <tr>
                <td>11</td>
                <td><a href="https://dosen.unand.ac.id/web/detail?kode=-by--d3y5xc632bn12gd72gsaz--az--gt-9oUjk8y7f4590j65"
                        target="_blank">Yossyafra, Ph.D.</a></td>
                <td></td>
            </tr>

            <tr>
                <td>12</td>
                <td><a href="https://dosen.unand.ac.id/web/detail?kode=-by--d3y5xc632bn12gd72gsev--cx--cx-9oUjk8y7f4590j65"
                        target="_blank">Nila Anggraeny, MSi., Psikolog</a></td>
                <td></td>
            </tr>

            <tr>
                <td>13</td>
                <td><a href="https://dosen.unand.ac.id/web/detail?kode=-cx--d3y5xc632bn12gd72gsjq--az-9oUjk8y7f4590j65"
                        target="_blank">Ir Titi Kurniati, M.T</a></td>
                <td></td>
            </tr>

        </table>

    </div>
    <br>
@endsection
