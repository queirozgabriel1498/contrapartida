import { render, screen } from '@testing-library/react'
import { RouterProvider } from 'react-router'
import { describe, expect, it } from 'vitest'
import { createTestRouter } from './router'

describe('AppLayout', () => {
  it('renders the product name and the home page', () => {
    render(<RouterProvider router={createTestRouter('/')} />)

    expect(
      screen.getByRole('link', { name: 'Contrapartida' }),
    ).toBeInTheDocument()
    expect(
      screen.getByRole('heading', { level: 1, name: 'Bem-vindo' }),
    ).toBeInTheDocument()
  })
})
