use std::{env, fs, path::PathBuf, process::ExitCode};

use image::imageops::FilterType;
use serde_json::json;

struct Args {
    input: PathBuf,
    output: PathBuf,
    quality: f32,
    max_width: u32,
}

fn parse_args() -> Result<Args, String> {
    let mut posisi: Vec<String> = Vec::new();
    let mut quality = 80.0_f32;
    let mut max_width = 1600_u32;

    let mut it = env::args().skip(1);
    while let Some(arg) = it.next() {
        match arg.as_str() {
            "--quality" | "-q" => {
                quality = it
                    .next()
                    .ok_or("--quality butuh nilai")?
                    .parse()
                    .map_err(|_| "quality harus angka 1-100")?;
            }
            "--max-width" | "-w" => {
                max_width = it
                    .next()
                    .ok_or("--max-width butuh nilai")?
                    .parse()
                    .map_err(|_| "max-width harus bilangan bulat")?;
            }
            _ => posisi.push(arg),
        }
    }

    if posisi.len() != 2 {
        return Err("pemakaian: cl-webp <input> <output.webp> [--quality 80] [--max-width 1600]".into());
    }
    if !(1.0..=100.0).contains(&quality) {
        return Err("quality harus 1-100".into());
    }
    if max_width == 0 {
        return Err("max-width harus lebih dari 0".into());
    }

    Ok(Args {
        input: PathBuf::from(&posisi[0]),
        output: PathBuf::from(&posisi[1]),
        quality,
        max_width,
    })
}

fn konversi(a: &Args) -> Result<serde_json::Value, Box<dyn std::error::Error>> {
    let bytes_before = fs::metadata(&a.input)?.len();
    let mut img = image::open(&a.input)?;

    // Perkecil hanya jika lebih lebar dari batas; rasio asli dipertahankan
    if img.width() > a.max_width {
        let tinggi = ((img.height() as u64 * a.max_width as u64) / img.width() as u64).max(1) as u32;
        img = img.resize_exact(a.max_width, tinggi, FilterType::Lanczos3);
    }

    let (w, h) = (img.width(), img.height());
    let data: Vec<u8> = if img.color().has_alpha() {
        let rgba = img.to_rgba8();
        webp::Encoder::from_rgba(rgba.as_raw(), w, h).encode(a.quality).to_vec()
    } else {
        let rgb = img.to_rgb8();
        webp::Encoder::from_rgb(rgb.as_raw(), w, h).encode(a.quality).to_vec()
    };

    // Tulis ke file sementara lalu ganti nama, supaya tidak ada file setengah jadi
    let tmp = a.output.with_extension("webp.tmp");
    fs::write(&tmp, &data)?;
    fs::rename(&tmp, &a.output)?;

    Ok(json!({
        "ok": true,
        "width": w,
        "height": h,
        "bytes_before": bytes_before,
        "bytes_after": data.len()
    }))
}

fn main() -> ExitCode {
    let hasil = match parse_args() {
        Ok(a) => konversi(&a),
        Err(e) => Err(e.into()),
    };

    match hasil {
        Ok(v) => {
            println!("{v}");
            ExitCode::SUCCESS
        }
        Err(e) => {
            println!("{}", json!({ "ok": false, "error": e.to_string() }));
            ExitCode::FAILURE
        }
    }
}